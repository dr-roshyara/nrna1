# EKS-112: the product context map gets the four unambiguous contexts and a completeness check (plan)

| Field | Value |
|---|---|
| **Status** | **COMPLETE: PBDIGIT-434 ACCEPTED BY THE PRINCIPAL (2026-11-30)**, after two reviews and two authorised records corrections (§5). *Superseded:* APPROVED AND AUTHORISED (2026-11-30), IN PROGRESS. Three separate acts, each recorded by the user's answer of 2026-11-30:<br>(1) **Principal** approves the R2 plan;<br>(2) **Knowledge Manager** approves the schema edit (OWNERS);<br>(3) **Principal** authorises implementation (tests first; stop at the independent review).<br>The §2 decisions are confirmed as proposed. **Election: PENDING in the completeness test, as planned** (Principal's choice over the commission's draft "no Election entry", which would have removed the test's drift detection). Not yet a decision-record row; the decision-record maintainer may add one. |
| **Story** | **`docs/publicdigit/backlog/PBDIGIT-434-context-map-four-contexts-and-completeness-test.md`** (owner). Originally drafted as EKS-112 (`docs/knowledgeos/backlog/EKS-112-…`), **reclassified 2026-11-30** (EKS/PKS boundary assessment accepted by the Principal). The filename keeps its original name for traceability. |
| **Ownership** | **PublicDigit / PKS owns the implementation:** the map (`docs/knowledge`, PKS by R-101), `OWNERS`, the product architecture test, the product guide step. **EKS is a consumer only**; no EKS code changes. The EKS-100 change point (D-5) is an EKS evaluation record: evidence about EKS, not product knowledge. |
| **Risk tier** | **R2** (EP-01 plan required). Classifier, 2026-11-30, on: `docs/knowledge/schema/bounded-contexts.yaml` (R0), `docs/knowledge/_meta/OWNERS` (R0), `developer_guide/eks_briefing/04_agent_integration.md` (R0), `tests/Architecture/BoundedContextMapCompletenessTest.php` (**R2**, "architecture fitness functions and invariant guards"). Also changed: `docs/eks/evaluation/20261128-eks-impact-observation.md` (docs, R0). |
| **Decision basis** | EKS-102 proposal rev 3.1 §2, §2.3 (accepted as a basis; not applied); readiness note `20261130-1900-…` |

Engineering briefing: skipped — no production-code path under a bounded context is changed (a schema under docs/, an architecture test, records)

## 1. Objective
Correct the existing product context map so that the four ratified, unambiguous contexts route, and add a fitness test so the map cannot silently go stale again. Routing improves; no knowledge is added.

## 2. Decisions (PROPOSED until the Principal confirms)
| # | Proposed | Basis |
|---|---|---|
| D-B1 | **B-1:** apply now, with an EKS-100 method change point | EKS-100 has observed 0 of 10 tasks; the gate has no predictable end |
| D-B2 | **B-3:** route ARB §3.7 separately (a governance act, not part of this story) | Election and Voting are not the implementer's decision |
| Q-2 | key `reference-geography` | proposal §2.2 (kebab-case value vocabularies) |
| Q-5 | **PublicDigit architecture test** `tests/Architecture/BoundedContextMapCompletenessTest.php` (see §3, disagreement) | the product's `*CompletenessTest` convention (e.g. `EventRegistryCompletenessTest`) |
| Q-6 | four OWNERS rows with owner **"(to assign)"** | 8 of the 10 existing context rows read "(to assign)"; ownership is a governance act, so no person is invented |
| Q-3 | Geography: **no change**. It is already mapped (`geography → app/Contexts/Geography`); its missing baseline row stays an open question | schema l.49–52; proposal §5 |
| Q-8 (new) | `app/Domain/*` coverage is **out of scope**; recorded as open | `app/Domain` holds Election (mapped), Finance, Locale, Shared, ValueObjects, Voting. Each would need a governance status. |

**Gate from OWNERS (not optional):** "Edit `schema/*.yaml` (vocabularies) → Knowledge Manager" approval. The schema edit needs the Knowledge Manager's recorded approval, in addition to the Principal's plan approval.

## 3. Disagreement recorded: where the check lives (Q-5)
- **The direction said:** "within the existing EKS verification/test conventions".
- **Why not EKS:** EKS is product-independent by an executable rule:
  - `test_eks_production_code_names_no_product` and `test_eks_package_ships_no_product_data` (EKS-71 boundary).
  - "Every PublicDigit `app/Contexts/*` folder is mapped" is a product property, and the proposal itself calls it "a product-side check".
- **Recommended:** the product's own architecture-test convention.
- **Alternative:** `scripts/knowledge-lint.php`, which already loads this schema (l.298). But it exits 0 unless `--strict`, so a gap would only warn.

## 3a. Design
- **D-1 Schema.** Add the four entries exactly as proposal §2.1:

  | Key | `code_path` |
  |---|---|
  | `identity` | `app/Contexts/Identity` |
  | `organisation` | `app/Contexts/Organisation` |
  | `platform` | `app/Contexts/Platform` |
  | `reference-geography` | `app/Contexts/ReferenceGeography` |

  - Descriptions are taken from the ratified baseline §3 (D-214), shortened only.
  - The header line "Mirrors the real bounded contexts in app/Contexts/" is corrected to say that unmapped folders are listed in the completeness test as pending.
  - **No format change.**
- **D-2 Completeness test** (PHPUnit, no database, no Laravel boot needed):
  - It reads the schema YAML and lists the `app/Contexts/*` directories.
  - Every directory must equal some entry's `code_path`, or appear in a `PENDING` constant with its open-decision reference. Today that is exactly `Election => 'ARB question, EKS-102 proposal §3.7 (not yet answered)'`.
  - **Also fails** when:
    - a `PENDING` entry has become mapped (a stale exception);
    - a `PENDING` entry no longer exists;
    - a `code_path` points to a missing directory.
  - The `PENDING` list grants **no** governance status. It names the open decision only.
- **D-3 OWNERS:** four rows: `identity`, `organisation`, `platform`, `reference-geography`, each "(to assign)".
- **D-4 Guide 04, l.100:** the unmapped list becomes "Election (pending ARB §3.7)", with a pointer to the test.
- **D-5 EKS-100 change point.** A section "Method change point MC-1" in `docs/eks/evaluation/20261128-eks-impact-observation.md`, giving:
  - the schema commit (effective change point);
  - the reason (the four contexts now route);
  - **what flips:** for paths under the four contexts, E-4 moves from `UNRESOLVED_PATH` (refused, no context) to `MISSING_PACKAGE` (refused, no package), while the Membership pilot remains the only package;
  - which rows precede it: the 10 baseline rows and transition rows S-4 and GB-4 (all of them, since 0 of 10 accepted tasks are recorded);
  - which rows follow: all task rows T-4 … T-13;
  - the statement that this is **a method change, not a causal claim** about EKS performance.

  EKS-100's design is not otherwise changed.

## 4. Test list (RED first)
| # | Test | Expectation |
|---|---|---|
| T-1 | Completeness test on the current tree (before D-1) | **fails**, naming Identity, Organisation, Platform, ReferenceGeography as unmapped |
| T-2 | After D-1 | passes; Election accepted only as PENDING with its reference |
| T-3 | Planted: a new empty `app/Contexts/Xyz` (temporary fixture root, never the real tree) | fails naming Xyz |
| T-4 | Planted: a `PENDING` folder also mapped | fails as a stale exception |
| T-5 | Planted: a `code_path` to a missing directory | fails |
| T-6 | EKS briefing for `app/Contexts/Organisation/X.php` with the real schema | resolves to `organisation`, then `MISSING_PACKAGE`: routing only, no knowledge |
| T-7 | EKS suite and `npm run knowledge-lint` | unchanged green / no new errors |

T-3 … T-5 use a fixture directory, so the real `app/` is never touched. The check's logic takes the root as a parameter.

## 5. Task checklist (after approval)
- [x] Knowledge Manager approval for the schema edit recorded (2026-11-30; Status row).
- [x] RED `3ce4f248b`: the real-tree test fails naming exactly Identity, Organisation, Platform, ReferenceGeography. Six planted-fault fixture tests pass.
- [x] GREEN `563a79dd3`: D-1, D-3.
  - 7/7 pass.
  - T-6: Organisation → `organisation` → `MISSING_PACKAGE`; Membership → briefing; Election → `UNRESOLVED_PATH`. The observation went to a scratch file, not the EKS-100 log.
  - T-7: EKS suite 382 passed; knowledge-lint unchanged (37 documents, all pass).
  - No `maturity` was invented for the new entries.
- [x] D-4: guide 04 was made generic at the reclassification (`e9f2f29a3`).
- [x] D-5: MC-1 in `fd934b632`.
- [x] Developer guide step: `developer_guide/architecture/04_bounded_context_map_completeness.md` (`fd934b632`). `doc-placement` covers `docs/` only; the product's cross-cutting architecture-guide area holds it.
- [x] Independent read-only review: **ACCEPT WITH CONDITIONS**, recorded verbatim in `docs/publicdigit/architecture/reviews/2026-11-30-pbdigit434-independent-implementation-review.md`.
  - F-1 (medium) was open: MC-1's E-4 description was too narrow; mixed-path tasks become `CONFLICTING_SCOPE`. **Closed** below.
  - F-2 … F-4 (low) and F-5 … F-8 (notes) are open.
  - None is repaired without authorisation. **Stopped at the Principal.**
- [x] Records correction 1 (authorised): `48b6cbfe4`.
  - Closed: F-1 (MC-1), F-2 option (b), F-3 (own TODO rows), F-4 (§5a), F-6, F-8.
  - F-5 → PBDIGIT-435. F-7 stays an unresolved attribution note.
  - Review of that correction: **ACCEPT WITH CONDITIONS** (`448f724ff`): one low condition and three notes.
- [x] Records correction 2 (authorised with acceptance; no further review, per the Principal): this commit.
  - MC-1 row 1 qualified, plus the unmapped-path row.
  - V-2's reference points to the EKS-100 plan.
  - V-1's attribution is qualified ("original commission text not filed").
  - This status and progress are updated.
- [x] **PBDIGIT-434 ACCEPTED by the Principal (2026-11-30).** The acceptance covers the reviewed implementation with these corrections. It does not authorise deployment, PBDIGIT-435, Election/Voting (ARB §3.7), `app/Domain/*` or EKS changes.

## 5a. Deviations from the approved plan (review F-4; recorded 2026-11-30; the text above is left as approved)
| # | Approved text | What happened | Why | Evidence | Within scope? |
|---|---|---|---|---|---|
| V-1 | D-4: guide 04's unmapped list becomes "Election (pending ARB §3.7), with a pointer to the test" | Guide 04 (an EKS guide) was made **generic**: no product contexts, no pointer to the product test | The EKS/PKS boundary assessment, accepted by the Principal: an EKS guide must not list product contexts. The generic wording was made per the Principal's reclassification commission (original commission text not filed). *(Qualified 2026-11-30, records-correction review note 3.)* Verified in the repository: the reclassification and its acceptance (`e9f2f29a3` message; EKS-112 Status) and the implemented wording | `e9f2f29a3` | **Authorised** (reclassification commission); not a silent deviation |
| V-2 | D-5: "rows follow: all task rows T-4 … T-13" | MC-1 says "every cohort row entered from now on" | No cohort rows exist yet (0 of 10). "T-4 … T-13" are checklist steps of the **EKS-100 plan** (`docs/plans/20261128-1102-eks-impact-observation-plan.md:113`, "One row per accepted task"), not of this plan, whose tests end at T-7. *(Reference corrected 2026-11-30, records-correction review note 2.)* The new wording is the accurate one | `fd934b632` | Scope clarification (wording) |
| V-3 | Risks: change point "committed with the schema change" | MC-1 is in `fd934b632`, 74 s after the schema commit `563a79dd3` | The change point cites the schema commit's full id, which exists only after that commit | `563a79dd3`, `fd934b632` | Scope clarification; no observation was recorded between the two |
| V-4 | §2 headed "PROPOSED until the Principal confirms"; §7 lists open questions | All of §2 was confirmed and §7 was answered on 2026-11-30 (Status row); the headings were not updated | Left as approved text; this note records the resolution | Status row | Records only |
| V-5 | D-5: MC-1's E-4 description | Too broad for mixed-path tasks; corrected additively | Review F-1 | the review; the MC-1 correction | Authorised records correction |

No deviation changed code, the schema, the test or the scope beyond what the Principal authorised.

## 6. Risks
| Risk | Mitigation |
|---|---|
| The architecture test needs Laravel boot or a database | plain YAML and directory reads; no `RefreshDatabase`; never touches the development DB |
| EKS-100 comparability | the D-5 change point, committed with the schema change |
| An OWNERS row read as an ownership decision | "(to assign)", as the file already does |
| `PENDING` read as an approved exception | the test names the open decision; the guide states that it grants no status |
| Concurrent sessions committing | stage and commit in one command (lesson from EKS-110) |

## 7. Open questions (Principal)
- **Q-1:** approve this plan, and confirm D-B1, Q-2 and Q-6 as proposed?
- **Q-5:** accept the product architecture test as the check's home (my disagreement with "EKS conventions")?
- **D-B2:** route the §3.7 ARB question now? The ready text is in proposal §3.7; it is not routed by this story.
- **Knowledge Manager:** approve the schema edit?
- **Q-8:** `app/Domain/*` coverage: open; later?

## Out of scope; the next strategic step
A routed Organisation path still gets no knowledge. The next effectiveness step is an **Organisation knowledge-package pilot**, a separate commission.

## Traceability
- EKS-102 (proposal rev 3.1; closure reviews CL/CM/CF).
- EKS-100 plan `20261128-1102-…`.
- Readiness note `20261130-1900-…`.
- OWNERS (approval table).
- `test_architecture.py` (EKS-71 boundary).
