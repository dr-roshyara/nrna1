# PBDIGIT-461: Organisation lists its twelve C-2 types (A-3), plan

- **Status:** PROPOSED, **Rev 1.0**, 2026-12-14. Planning only. **Not authorised:** needs review routing (PDGE) and a Build Authorisation.
- **Story:** `docs/publicdigit/backlog/PBDIGIT-461-organisation-published-language-listing.md`.
- **Authority:** D-628 (1) (GA-1): "one small item each for Organisation (the twelve types; the docblock count corrected) … before C-2".
- **Base:** `election-flow-updated` at the commit that carries this plan.
- **Risk tier: R2** (classifier, 2026-12-14): `tests/Architecture/baselines/published-language.json`, `tests/Architecture/CommunicationBoundaryTest.php`, `tests/Architecture/CommunicationDependencyScanTest.php`, new `tests/Architecture/OrganisationPublishedLanguageListingTest.php` → R2 (architecture fitness functions); `developer_guide/organisation/**` → R0. **No `app/` file.** Review depth: per D-585 for R2, set by PDGE at routing.

Engineering briefing: skipped — EKS-85 suspended for Session A (EKS-127 / G-3 decision record §12)

## 1 · Objective
Put Organisation's twelve published types that C-2 needs on the shared published-language list, so Communication's guard (L1) and the ratchet (A-3) can accept them once C-2 allowlists them per adapter.

## 2 · Facts (verified 2026-12-14, read-only)
| # | Fact |
|---|---|
| F-1 | `published-language.json` has 38 entries, sorted; of Organisation's types only `RootUnitIdentity` is listed (V-4) |
| F-2 | `app/Contexts/Organisation/Application/Published/` holds 15 types. Minus `RootUnitIdentity` (listed), `ExistenceBasis` and `EstablishedExistenceAnswer` (not named by D-628 (1)): **the twelve** of the story |
| F-3 | No entry of `baselines/architecture-ratchet.json` (or `shared-contents.json`) mentions any of the twelve, so listing them makes **no ratchet entry stale** |
| F-4 | Listing does **not** admit: Communication's scan accepts another context's type only if it is in `CONSUMER_ALLOWLIST` **and** listed (V-3). `CONSUMER_ALLOWLIST` stays `[]` |
| F-5 | **C-1a's tests use `MembersOfScopeAsAt` as an unlisted type:** `CommunicationDependencyScanTest::test_L1_…` (line 1393, "planted unpublished entry"), and case `N8` (line 179, "unlisted, not allowlisted Organisation type in Infrastructure"). After listing, test_L1's planted case is **no longer flagged** (L1 passes), and N8 is still flagged, but only because it is not allowlisted, so its "unlisted" meaning is lost. `N9` (allowlisted type in Domain) is unaffected |
| F-6 | `CommunicationBoundaryTest`'s docblock (line 33) says "the **eleven** Organisation types"; O-1 made them twelve (V-5) |
| F-7 | `ArchitectureRatchetTest` (line 187) already checks that every listed type exists |

## 3 · Scope (allowlist)
| Path | Change |
|---|---|
| `tests/Architecture/baselines/published-language.json` | add the twelve FQCNs, keeping the sorted order |
| `tests/Architecture/CommunicationBoundaryTest.php` | **docblock only:** "eleven" → "twelve" (D-628 (1)). Constants unchanged |
| `tests/Architecture/CommunicationDependencyScanTest.php` | **F-5 only:** test_L1's planted entry and case N8 use a **synthetic, never-listed** FQCN (`App\Contexts\Organisation\Application\Published\NeverListedFixture`) instead of `MembersOfScopeAsAt`, so both keep their meaning. Nothing else; no assertion removed or relaxed |
| new `tests/Architecture/OrganisationPublishedLanguageListingTest.php` | §5 |
| new `developer_guide/organisation/16_pbdigit461_published_language_listing.md` + `00_index.md` row | the guide (D-621) |
| evidence `docs/publicdigit/organisation/evidence/<date>-pbdigit461/` | RED, GREEN, faults, regression |

**Not in scope:** `CONSUMER_ALLOWLIST` (C-2's, per adapter); `ExistenceBasis`, `EstablishedExistenceAnswer` (Q-461-1); any `app/` file; Governance (PBDIGIT-462).

## 4 · Design decisions
- The providing context lists (A-3; D-628 (1)); admission stays the consumer's (C-1a §5.3).
- Exactly the twelve: the new test asserts the **exact** set of listed Organisation types (the twelve plus `RootUnitIdentity`), as `ReferenceGeographyPublishedContractTest` does for its context. Over-listing fails.
- C-1a's fixtures are changed only where listing would silently empty them (F-5), and to a synthetic type that can never be listed, so the planted cases keep their strength.

## 5 · Test-first plan (RED → GREEN)
| Test | Asserts | On base | After |
|---|---|---|---|
| **T1** (new) | the twelve exact FQCNs are in `published-language.json` | **RED** (0 of 12) | passes |
| **T2** (new) | the listed Organisation types are **exactly** `RootUnitIdentity` + the twelve | **RED** (only 1 listed) | passes |
| **T3** (new) | each of the twelve is in `Application/Published/` and exists | passes (control) | passes |
| **T4** (C-1a, changed fixture) | test_L1: a planted **never-listed** Organisation entry is flagged L1 | passes with the synthetic fixture **before** the listing; **shown necessary by PF-4** | passes |
| **T5** (C-1a, changed fixture) | N8: the never-listed, not-allowlisted type in Infrastructure is flagged (rule 4) | as T4 | passes |
| Regression | `ArchitectureRatchetTest` (existence, no stale entries); the whole Architecture suite **by test name** against the pre-change baseline (only T1–T3 new; the 72 environmental errors unchanged) | — | unchanged |

**Order:** first the C-1a fixture change (T4, T5), run green on base; then T1, T2 RED; then the listing → GREEN; then the docblock.

**Planted faults:**
| Fault | Caught by |
|---|---|
| PF-1 list eleven (omit `OrganisationNowAnswer`) | T1 |
| PF-2 also list `ExistenceBasis` | T2 |
| PF-3 a misspelt FQCN | T1, and `ArchitectureRatchetTest`'s existence check |
| PF-4 keep `MembersOfScopeAsAt` as test_L1's planted entry | test_L1 fails after the listing (the planted case is no longer flagged): this shows why F-5's change is needed |

## 6 · Risks
| Risk | Mitigation |
|---|---|
| Listing is mistaken for admission | F-4; T-cases in C-1a unchanged; the guide says so |
| A C-1a planted case silently loses its meaning | F-5 change; PF-4 |
| Over-listing | T2 |

## 7 · Questions
- **Q-461-1:** `ExistenceBasis` and `EstablishedExistenceAnswer` are in `Published/` but unlisted, and not named by D-628 (1). **Proposed: leave them unlisted** (no consumer needs them); record as an observation, not a gap.

## 8 · Next actions
1. PDGE routes the review (R2).
2. The Principal issues a Build Authorisation naming this plan, base and §3's allowlist.
3. Session A builds test-first (§5), with evidence and the guide; review; acceptance.

**Traceability:** D-423, D-553, D-554, D-585, D-621, D-628 (1); PD-Architect `6567ccf91` (V-4, V-5, GA-1); C-1a plan `docs/plans/20261210-1553-pbdigit446-c1-communication-guard-and-domain-plan.md` §5.3; PBDIGIT-446, PBDIGIT-448, PBDIGIT-462.
