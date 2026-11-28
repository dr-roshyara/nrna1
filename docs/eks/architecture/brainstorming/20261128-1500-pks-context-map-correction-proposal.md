# PKS context-map correction: proposal (from EKS-102; not applied)

| Field | Value |
|---|---|
| **Status** | **PROPOSAL · REVISION 2 · NOT APPLIED · NOT RATIFIED.** Revision 2 (2026-11-28) answers the closure review (`20261128-1600-eks-102-closure-review.md`: §3.1 accepted as a decision basis; §2/§3.2 returned), under the commission "EKS-102 Closure and Election Mapping Revision". Revision 1: `2ec6aa3e4` |
| **Subject** | `docs/knowledge/schema/bounded-contexts.yaml`: PKS vocabulary, owned by the Knowledge Manager (OWNERS) |
| **Prepared by** | Claude Code (Opus 5.5); not independent. Election evidence gathered by a read-only subagent; the author spot-checked AKT l.137, `deptrac.yaml` l.43–47, the hexagonal baseline l.222–223, `BallotCollection.php:9`, and the ADR_1722 and hexagonal-baseline status lines |
| **Labels** | [V] verified · [I] inference · [P] Principal / ARB judgement · [R] recommendation |
| **Baseline** | HEAD `3c5b12e0c` |
| **Timing** | **Nothing is applied before EKS-100 closes** (closure review CL-5: S-3 is an open Organisation cohort task, so mapping `organisation` would flip its E-4 value) |

## 0. Revision 2 traceability
| Finding | Change |
|---|---|
| CL-1 | The strategic baseline is **RATIFIED** (D-214). Election and Voting are ratified contexts; only their **release** is [DEF]. EL-3 ("decide the context model") is **withdrawn** |
| CL-2 | The 2026-08-01 routing and its continuation as **AMB-2** are cited; the question is routed accordingly |
| CL-3 | deptrac / ADR-T7, GreenfieldCoreArchitectureTest, the PushB Blueprint (FROZEN), EM-ARCH-001 (APPROVED), PB-004, PB-006, WP-7/R-66, MembershipElectionBoundaryTest and the hexagonal baseline (ACCEPTED) are all reconciled in §3 |
| CL-4 | `app/Domain/Voting` is added |
| CL-5 | Q-1 is fixed: **after EKS-100 closes** |
| CL-8 | Knowledge-infrastructure implications are completed (§2.3); the Organisation description is completed (§2.1) |
| CL-9 | Counts corrected: 14 imports of `App\Domain\Election` in 11 files. **The guide-04 list is at l.100** (verified; the review's "l.99" is off by one) |

## 1. Current state [V]
- **The schema:** 12 keys, unchanged since `faa8d61e2` (2026-06-27).
  - Its header ("Mirrors the real bounded contexts in app/Contexts/ (+ root app/Domain/Election)") is no longer true.
  - It has one `code_path` string per key (EKS `parse_context_map`, `domain/briefing.py:260–276`).
- **Unmapped `app/Contexts` folders:**
  - Identity (70 files);
  - Organisation (41);
  - Platform (133);
  - ReferenceGeography (161);
  - **Election** (100).

  `app/Domain/Voting` (19) is also outside the schema.

## 2. The four unambiguous contexts (§3.1 accepted as a decision basis)

### 2.1 Proposed entries
Descriptions are taken from the **ratified** baseline §3 rows (D-214), shortened only; no responsibility is added.

| Key | `code_path` | Description (baseline §3, ratified) | Class (§2) |
|---|---|---|---|
| `identity` | `app/Contexts/Identity` | Platform identity: Person (registered people only), Account, login address, authentication, sessions, account lifecycle, `PersonRef` issuance and resolution, claims, bindings | Generic |
| `organisation` | `app/Contexts/Organisation` | The organisation's people and structure: organisation-local person records and profiles; affiliations and capacities (User, Member, Worker, Guest); **units; belonging and placement**; workspace grants; case grants once recorded locally. Decides no right (K-4); does not own membership truth (D-103) | Supporting |
| `platform` | `app/Contexts/Platform` | Organisations as tenants: organisation registry, database locator, platform status and `schemaState`, service-operation grant records, D-170 pending case-grant records | Generic |
| *Reference Geography* (key: §2.2) | `app/Contexts/ReferenceGeography` | The shared official map: official reference units (`ReferenceUnitId`, minted once, never reused), revisions, approvals; its own stewardship roles. Release [DEF] (D-147) | Generic |

### 2.2 Key naming for Reference Geography [V/I]
- **Constraints:**
  - The key is also the `docs/knowledge/domains/<context>/` folder name (META-NAMING l.37, "one per bounded context").
  - META-NAMING (approved, authoritative) sets **filenames to lowercase kebab-case**.
  - Existing keys are single words, so there is no multi-word precedent.
  - EKS and knowledge-lint accept any string key.

| Option | Basis | Note |
|---|---|---|
| **`reference-geography`** | the kebab-case rule for names in the knowledge tree | **[R] recommended:** follows the only written naming rule |
| `reference_geography` | none in the EKP | snake case has no precedent |
| `referencegeography` | single-word precedent | poor readability |

### 2.3 Knowledge-infrastructure implications (when applied after EKS-100; not now)

| Area | Path / dependency | Effect |
|---|---|---|
| Schema | `docs/knowledge/schema/bounded-contexts.yaml` | four entries; header comment corrected |
| Domain folders | `docs/knowledge/domains/<key>/` (META-NAMING l.37) | four folders, each with a README card (as `domains/geography/README.md`), or a recorded exception |
| Portal | `docs/knowledge/portal/INDEX.md`; `portal/hubs/` (only election and adjudication hubs exist) | hubs optional; an INDEX mention if folders are added |
| OWNERS | `docs/knowledge/_meta/OWNERS` domain-owner table | four rows (owner to assign, Q-6) |
| knowledge-lint | `scripts/knowledge-lint.php` l.298, l.410 (enum); l.446–449 (`boundary_consistency`, keyed on `bounded_context`) | additive enum. Cross-context relationships from the new contexts become checkable |
| knowledge-graph | `scripts/knowledge-graph.php` l.52, l.73–76 (groups nodes by `bounded_context`) | new groups appear only when cards use the keys |
| Schema consumers | `knowledge-schema.yaml` l.9, l.43; `governed-registers.yaml` l.13 | references to the file, not to keys; no change |
| EKS briefing | npm `eks:briefing --schema …` | the four become routable. Refusals change from `UNRESOLVED_PATH` to `MISSING_PACKAGE`, **which is why application waits for EKS-100** |
| EKS tests | `test_briefing.py:29` uses the real schema | no test uses these folders. Run the suite on application |
| Guide | `developer_guide/eks_briefing/04_agent_integration.md` l.100 (unmapped-folder list) | update |
| Context-map validation | a product-side check that every `app/Contexts/*` folder (and `app/Domain/*`, CL-4) is mapped or a recorded exception | RED first, in its own story; location Q-5 |
| A′ / CLAUDE.md; packages; EKS-99 | — | **unchanged** |

## 3. Election and Voting: code-to-context mapping analysis (revised; returned section)

### 3.1 The authoritative context model [V]
- **D-214** (record l.1464): "The PublicDigit Strategic DDD Baseline v1.1, revision 4, is RATIFIED … It adds no rule; the decision record governs where they differ."
- The baseline's status note (l.356–363): "It is the current context map."
- **Election** (baseline §3 l.93): election lifecycle. It owns the electorate, issuance, the election committee and officers, and the committee's acts within its competence (D-23). Store O. **Boundary [RAT]** (act §11–§12); release **[DEF]** (D-146).
- **Voting** (l.94): anonymous ballots, "no voter link". Owns no authority. Store O. Release **[DEF]**. BDR-12.
- **§2 classification (D-211):** Voting is **Core**; Election lifecycle is **Supporting** (BDR-08).
- **[V] The ratified baseline names no code folder for either context.** The strategic model is settled; **the code mapping is not**.

### 3.2 The earlier routing [V]
- **AKT Part 2** (`architecture_legacy/knowledge_transfer/20260801_2105_akt_part2_programme_architecture.md`; status "AUTHORED, not ISSUED").
  - §2.2.1 l.135: "an identifier collision across three near-homonyms".
  - **l.137:** "Routed, not enacted. *Which of the three is the bounded context, and what the other two are, is a modelling question for the ARB — not a YAML edit.* Do not 'fix' this by adding a key."
- **AKT Part 9 §5.2** (l.146) and the **PKS proposal** (l.599, under PMR-10, ADOPTED) repeat it.
- **Carried forward as AMB-2** in `docs/publicdigit/adr/ADR_20260813_1722_Architecture_Authority_And_Code_Placement.md`:
  - status **PROPOSED**;
  - l.265: "`Election` vs `Elections` naming collision … ARB";
  - l.292: "UNDECIDED".
- **No ARB ruling has answered it** (ARB rulings log and decision record searched).

### 3.3 The four code structures: evidence per structure

| Structure | Files / commits | Origin | Coupling | Associations, with the source's own authority |
|---|---|---|---|---|
| `app/Contexts/Election` | 100 / 15 | 2026-07-08, PB-004 (CLOSED) | used by 1 `app/` file (AuditCleanup) and 39 test files. Imports none of the other three | **Election.** deptrac `paths` and Election layers (ADR-T7, **Accepted**); GreenfieldCoreArchitectureTest ("a complete Hexagonal context"); PushB Blueprint loop "Election reacts" (**FROZEN**); EM-ARCH-001 Model A committee operating core (**APPROVED PO/ARB**; placement from EM-ARCH-002, **PROPOSED**); WP-7 EPW (R-66 **ACCEPTED**); hexagonal baseline §11 "operating core: lifecycle, determinations, evidence windows" (**ACCEPTED**). **Caveat:** its own ACL docblock and ADR_1722 §5 (**PROPOSED**) place lifecycle-state authority in the legacy model |
| `app/Domain/Election` | 109 / 41 | 2025-09 (pre-Contexts) | used by **74** `app/` files and 168 test files | **Election (live).** Lifecycle "CURRENT AUTHORITY" (ADR_1722 §5, **PROPOSED**, citing ADR_20260807_1500 as ACCEPTED, *not opened here*); D-289 "Election is the live production system". Also **Security / BallotAuthorization (68 namespace declarations)**: ballot-side functions. Schema key `election` labels it "root domain … ballot security", maturity "core" |
| `app/Contexts/Elections` | 82 / 24 | 2026-05-18, Phase B.1 | used by 19 `app/` files; imports `App\Domain\Election` (14 imports, 11 files) | **Mixed:** electorate, eligibility, voter assignment and entitlement (Election: "electorate") **and** `Domain/Ballot` validation and cast authorisation (Voting: "ballots"). Hexagonal baseline: "two modules of one bounded context … `Elections` is the electorate and ballot side" (**ACCEPTED**); ADR_1722 l.193: not to become the Election BC "absent an explicit ADR" (**PROPOSED**); schema key `elections` |
| `app/Domain/Voting` | 19 / 1 | 2026-05-11 | **no `app/` importer**; 3 test files | a voting and quorum engine plus a "governance semantic" layer. **No authority associates it with the Voting context.** The conformance review (not an authority) calls it legacy voting code with no production caller. **[V] `ValueObject/BallotCollection.php:9` holds `array{voter: string, selection: string}`** (see §3.6) |

### 3.4 Conflicts between sources [V]
1. **One context or two.** The hexagonal baseline (ACCEPTED, 2026-11-13) calls Election and Elections "two modules of one bounded context" and puts **ballots** in Elections. The ratified strategic baseline (D-214, 2026-11-12) assigns ballots to **Voting**, a separate context. **[I]** D-214 is the ratified strategic model, and the decision record "governs where they differ". The hexagonal baseline is a tactical document; how far it can place ballots is a question for the ARB.
2. **Where lifecycle authority lives.** The hexagonal baseline says `Contexts/Election`. ADR_1722 (PROPOSED) and the ACL docblock say the legacy `Domain/Election` model.
3. **Tests versus placement authority.** MembershipElectionBoundaryTest treats all three Election folders, including the `votes`/`results` tables, as "Election-owned". VotingEntitlementSinglePointTest governs `Contexts/Elections`. The placement ADR is only PROPOSED.
4. **Classification labels.** The schema says `election` is "core" and the portal hub calls it "The core domain". Under D-211, Voting is Core and Election lifecycle is Supporting.
5. **Registry versus deptrac.** The one deptrac-governed Election folder has no key. AMB-2 is UNDECIDED.

### 3.5 Answers to the commission's ten questions

| # | Question | Answer |
|---|---|---|
| 1 | The ratified contexts | **Election** (lifecycle: electorate, issuance, committee and officers) and **Voting** (anonymous ballots, no voter link). D-214 [V] |
| 2 | Structures associated with each | **Election:** `Contexts/Election` (strong; several accepted/approved/frozen artifacts), `Domain/Election` (live lifecycle; also ballot security), `Contexts/Elections` (electorate side). **Voting:** no structure is associated by any authority. The ballot functions sit in `Contexts/Elections/Domain/Ballot` and `Domain/Election/Security`. `Domain/Voting` is unassociated [V/I] |
| 3 | Evidence | §3.3, with each source's authority |
| 4 | Ambiguous | `Contexts/Elections` (Election and Voting functions mixed); `Domain/Election` (lifecycle plus ballot security); where lifecycle authority sits; `Domain/Voting`'s status |
| 5 | Shared / legacy / transitional | `Domain/Election`: live production (D-289), strangler target (ACL docblock). `Contexts/Elections`: live, governed by tests. `Domain/Voting`: unreferenced. `Contexts/Election`: greenfield |
| 6 | Mappings that would violate a decision or routing | adding a key for `Contexts/Election` alone ("Do not 'fix' this by adding a key": AKT, authored not issued; AMB-2 routed to the ARB); declaring `Contexts/Elections` the Election BC (ADR_1722 Case 3, PROPOSED); a `voting` key over any folder, which asserts Voting's placement and no authority has decided it; any move or rename (ADR_1722 Case 4 "STOP. Do not move."; R-40 A3) |
| 7 | Requires ARB modelling | which structures are the **Election** context, which belong to **Voting**, and which are legacy/compatibility; the ballot functions' home given the ratified Voting context; `Domain/Voting`'s status (AMB-2, extended) |
| 8 | Requires a PKS vocabulary/schema decision | after the ARB answer: one key per **context** with several paths (needs a schema-format change **and** an EKS change), or keys per **module** (vocabulary drift away from contexts); the `election` key's label and description; owners |
| 9 | Unresolvable without an explicit architectural decision | items 7 and 8; conflict 3.4 (1) |
| 10 | Smallest next step | **route AMB-2, extended to the four structures under the ratified D-214 boundary, to the ARB as a modelling question.** Change no schema. Election and Voting stay unmapped |

### 3.6 Observation outside this commission's scope (reported, not acted on)
**[V]** `app/Domain/Voting/ValueObject/BallotCollection.php:9` declares `array{voter: string, selection: string}`. The model pairs a voter identifier with a selection.
- **This conflicts on its face** with the anonymity invariant (ADR-T11: "no voter↔vote linkage in any aggregate, event payload, or projection"; CLAUDE.md "Vote Anonymity (CRITICAL)"; Voting "no voter link", D-214).
- **[V]** The code has no production caller, and it lies outside every architecture scan (ADR-T11's guard covers the greenfield contexts only).
- **[R]** Record it as a **PublicDigit backlog item** (an anonymity-invariant observation) for the Principal. This commission does not create it ("no unrelated work"). The repository rule "discovered work never becomes a sentence in a reply" is met by this record and by the handover. Whether to file the backlog item is the Principal's call.

### 3.7 The ARB question (routed; proposed wording)
> "Under the ratified Strategic DDD Baseline v1.1 (D-214: **Election** = lifecycle, **Voting** = anonymous ballots, distinct contexts), and continuing AMB-2 (ADR_20260813_1722, PROPOSED) and the 2026-08-01 routing:
> (a) which of `app/Contexts/Election`, `app/Domain/Election` and `app/Contexts/Elections` implement the **Election** context, and which parts are legacy/compatibility;
> (b) where do the ballot functions (`Contexts/Elections/Domain/Ballot`, `Domain/Election/Security`) belong, given the ratified Voting context;
> (c) what is `app/Domain/Voting`;
> (d) how should the PKS vocabulary represent the answer?
> No migration, rename or move is requested."

**[R]** Until the ARB answers, Election and Voting stay **unmapped** in the schema, as a recorded, reasoned exception.

## 4. Alternatives considered (Election)
| Alternative | Why not |
|---|---|
| Add a key for `app/Contexts/Election` | the 2026-08-01 routing; AMB-2 undecided |
| Map `election` to `Contexts/Election` instead of `Domain/Election` | changes an existing key's meaning without an ARB answer |
| A new strategic DDD decision (revision 1's EL-3) | **withdrawn:** D-214 already decided the model (CL-1) |
| Consolidate the folders | migration; ADR_1722 Case 4; R-40 A3 |

## 5. Risks and open questions
- **R-1:** the ARB question stays unanswered, as it has since August. Mitigation: the Principal puts it on the ARB agenda explicitly.
- **R-2:** keys chosen now become references (hence §2.2).
- **R-3:** the anonymity observation (§3.6) stays unrecorded unless the Principal files it.

**Decisions for the Principal / ARB:**
- **Q-1:** timing: **after EKS-100 closes** (settled by CL-5; confirm).
- **Q-2:** the Reference Geography key (§2.2; `reference-geography` recommended).
- **Q-3:** `app/Contexts/Geography` (71 files): legacy, or a separate context? The ratified baseline has no Geography row.
- **Q-4:** **route the §3.7 question to the ARB** (AMB-2, extended).
- **Q-5:** where the context-map validation check lives.
- **Q-6:** owners for the four OWNERS rows.
- **Q-7:** file the §3.6 anonymity observation as a PublicDigit backlog item.

## 6. Confirmation
Nothing applied. The schema, OWNERS, domain folders, portal, guide 04, CLAUDE.md, the EKS code, EKS-100 and every code structure are unchanged. No code was moved, renamed or refactored.
