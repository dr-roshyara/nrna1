# PBDIGIT-462: Governance lists its three G-1b types and is admitted per accepted slice, plan

- **Status:** PROPOSED, **Rev 1.0**, 2026-12-14. Planning only. **Not authorised:** needs review routing (PDGE), **an answer to Q-462-1** (PD-Architect, then the Principal), and a Build Authorisation.
- **Story:** `docs/publicdigit/backlog/PBDIGIT-462-governance-published-language-listing-and-admission.md`.
- **Authority:** D-628 (1) (GA-1: "Governance (the three G-1b types)"); D-628 (2) (GA-2: "`GOVERNANCE_ADMISSION` is set per accepted slice. K-7 is admitted on D-553; K-5 is admitted on G-1a's acceptance. The change is made in the Governance listing item").
- **Base:** `election-flow-updated` at the commit that carries this plan. **Order:** after PBDIGIT-461 or independent of it (no shared lines except the JSON, which stays sorted).
- **Risk tier: R2** (classifier, 2026-12-14): `tests/Architecture/baselines/published-language.json`, `tests/Architecture/CommunicationBoundaryTest.php`, `tests/Architecture/Support/CommunicationDependencyScan.php`, `tests/Architecture/CommunicationDependencyScanTest.php`, new `tests/Architecture/GovernancePublishedLanguageListingTest.php` → R2; `developer_guide/governance/**` → R0. **No `app/` file.** Review depth: per D-585 for R2, set by PDGE at routing; **the L4 change alters C-1a's accepted guard, so PD-Architect confirms Q-462-1 first.**

Engineering briefing: skipped — EKS-85 suspended for Session A (EKS-127 / G-3 decision record §12)

## 1 · Objective
List the three G-1b types (K-7) and admit them for Communication's use on D-553, **and only them**, so C-2's audience part can be wired while every other Governance type (including K-5, which does not exist yet) stays refused.

## 2 · Facts (verified 2026-12-14, read-only)
| # | Fact |
|---|---|
| F-1 | `published-language.json` lists 12 Governance types (e.g. `AuthorityAnswer`, `GovernanceDays`, `FoundingRegistrarQuery`, the attestation types), and **none** of the three G-1b types (V-4) |
| F-2 | **L4 today is all-or-nothing.** `CommunicationBoundaryTest::GOVERNANCE_ADMISSION = null` (a `?string`); `CommunicationDependencyScan::allowlistProblems(array, ?string, array)` refuses a Governance allowlist entry **only when the value is null** (line 302). Any non-null value admits **every** listed Governance type |
| F-3 | So setting `GOVERNANCE_ADMISSION = 'D-553'` would admit the 12 already-listed Governance types too, **wider than D-628 (2)** ("K-7 is admitted on D-553") |
| F-4 | C-1a's `CommunicationDependencyScanTest::test_L4_no_governance_entry_before_g1` (lines 1416–1422) asserts `GOVERNANCE_ADMISSION` is null, and that **any** decision id admits `AuthorityAnswer` (`'D-000-fixture'`). Both encode the scalar design |
| F-5 | No ratchet baseline entry mentions the three types (no stale entries) |
| F-6 | GA-5 / D-628 (6): `ParticipationRuleAnswer`'s factory imports `Governance\Domain\Organisational\StandingRequirement` inside the class, not on its surface; accepted while G-T5 holds. **Unchanged here** |

## 3 · Q-462-1 (design; for PD-Architect, then the Principal)
**How is "admitted per accepted slice" recorded?**
- **(a) Keep the scalar:** `GOVERNANCE_ADMISSION = 'D-553'`. No guard change. **Admits all 15 listed Governance types**, not just K-7 (F-3). Contradicts D-628 (2)'s per-slice wording. *Not recommended.*
- **(b) Per type (recommended):** `GOVERNANCE_ADMISSION` becomes a map `FQCN => decision id`, holding exactly the three K-7 types `=> 'D-553'`. L4 refuses a Governance allowlist entry **not in the map**. K-5's types are added to the map, with their decision, when G-1a is accepted. **Narrows** L4 to what D-628 (2) says; changes C-1a's accepted guard (`allowlistProblems`'s second parameter, `?string` → `array<string,string>`) and its test_L4.
- **(c) Per slice id:** a map `slice => decision`, with each type tagged by slice. More structure than needed for two slices. *Not recommended.*

**This plan is written for (b).** If (a) is ruled, §4–§5 shrink to the listing plus one constant, and the guide records that L4 admits every listed Governance type.

## 4 · Scope (allowlist, under (b))
| Path | Change |
|---|---|
| `tests/Architecture/baselines/published-language.json` | add the three FQCNs, sorted |
| `tests/Architecture/Support/CommunicationDependencyScan.php` | `allowlistProblems(array $allowlist, array $governanceAdmission, array $published)`: L4 flags a Governance entry whose FQCN is not a key of `$governanceAdmission`; message names the entry and "not admitted (D-628 (2))". L1, L3 unchanged |
| `tests/Architecture/CommunicationBoundaryTest.php` | `GOVERNANCE_ADMISSION = [ the three FQCNs => 'D-553' ]`; its docblock states per-slice admission (D-628 (2)); `CONSUMER_ALLOWLIST` stays `[]` |
| `tests/Architecture/CommunicationDependencyScanTest.php` | test_L4 rewritten for per-type admission (§5 T3–T5), **keeping** its planted refusal of `AuthorityAnswer`; the other call sites pass `[]` where they passed `null` |
| new `tests/Architecture/GovernancePublishedLanguageListingTest.php` | T1, T2 |
| new `developer_guide/governance/28_pbdigit462_published_language_listing_and_admission.md` + `00_index.md` row | the guide (D-621) |
| evidence `docs/publicdigit/governance/evidence/<date>-pbdigit462/` | RED, GREEN, faults, regression |

**Not in scope:** `CONSUMER_ALLOWLIST` (C-2's); K-5 / G-1a (PBDIGIT-450); any `app/` file; GA-5's import (D-628 (6)).

## 5 · Test-first plan (RED → GREEN)
| Test | Asserts | On base | After |
|---|---|---|---|
| **T1** (new) | the three G-1b FQCNs are listed | **RED** | passes |
| **T2** (new) | the admission map is **exactly** the three G-1b FQCNs, each `=> 'D-553'` | **RED** (null) | passes |
| **T3** (test_L4, rewritten) | a planted allowlist entry `AuthorityAnswer` (listed, **not admitted**) is flagged L4 | passes on base (null refuses all) | passes (**not in the map**) |
| **T4** (test_L4, new case) | a planted allowlist entry `ParticipationRuleAnswer` (listed and admitted) raises **no** L4 problem | **RED** | passes |
| **T5** (test_L4, new case) | with an **empty** map, every Governance entry is flagged L4 (the pre-G-1 behaviour, kept as a case) | RED until the signature changes (type) | passes |
| Regression | test_L1, test_L3 and the scan cases (`null` → `[]` only); `ArchitectureRatchetTest`; the whole Architecture suite **by test name** against the pre-change baseline | — | unchanged |

**Planted faults:**
| Fault | Caught by |
|---|---|
| PF-1 option (a): a scalar admission that admits every listed Governance type | T3 (`AuthorityAnswer` passes L4) |
| PF-2 the map also holds `AuthorityAnswer` | T2, T3 |
| PF-3 omit `ParticipationVerdict` from the listing | T1 |
| PF-4 L4 checks listing instead of the map | T3 |

## 6 · Risks
| Risk | Mitigation |
|---|---|
| Changing an accepted C-1a guard | Q-462-1 confirmed by PD-Architect and the Principal first; the change narrows L4; test_L4 keeps its planted refusal |
| A Governance type admitted beyond K-7 | T2, T3, PF-1, PF-2 |
| GA-5's inner import crosses | out of scope; G-T5 still runs in regression |

## 7 · Next actions
1. PDGE routes Q-462-1 to PD-Architect, then the Principal; and the plan's review (R2).
2. The Principal issues a Build Authorisation naming this plan, base, §4's allowlist and the ruled option.
3. Session A builds test-first (§5), with evidence and the guide; review; acceptance.

**Traceability:** D-408, D-553, D-585, D-621, D-628 (1), (2), (6); PD-Architect `6567ccf91` (V-2, V-3, V-4, GA-1, GA-2, GA-5); C-1a plan `docs/plans/20261210-1553-pbdigit446-c1-communication-guard-and-domain-plan.md` §5.3 (L1, L4); PBDIGIT-446, PBDIGIT-447, PBDIGIT-450, PBDIGIT-461.
