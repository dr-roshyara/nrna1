# PKS context-map correction: proposal (from EKS-102; not applied)

| Field | Value |
|---|---|
| **Status** | **PROPOSAL · REVISION 3.1 · NOT APPLIED · NOT RATIFIED.** Revision 3.1 (2026-11-28): the CF-1 amendment authorised by the Principal ("Authorise the CF-1 amendment, then close EKS-102"); the live ballot store is added to §3.3, §3.4 (6), §3.5 Q2 and ARB questions 4–5. Revision 3 (2026-11-28) answers the second closure review (`20261128-1700-eks-102-second-closure-review.md`, CM-1 … CM-15), under the commission "EKS-102 Final Closure and EKS-101 Handover". **The ARB question (§3.7) is ready for routing; it has not been routed** |
| **History** | revision 2: `4abb63708` · revision 1: `2ec6aa3e4` |
| **Principal disposition so far** | §2 (four contexts) accepted as a decision basis; **applied only after EKS-100 closes**. §3 (Election/Voting) accepted with changes, which this revision makes |
| **Subject** | `docs/knowledge/schema/bounded-contexts.yaml`: PKS vocabulary, owned by the Knowledge Manager (OWNERS) |
| **Prepared by** | Claude Code (Opus 5.5); not independent. Every source cited in §3 was opened by the author in this revision, or by the evidence subagent and then spot-checked (marked) |
| **Labels** | [V] verified · [I] inference · [P] Principal / ARB judgement · [R] recommendation |
| **Baseline** | HEAD `8a9f38dee` |

## 0. Revision 3 traceability
| Finding | Change |
|---|---|
| **CM-1 (MAJOR)** | `app/Application/Election` (70 files) and `app/Models/Election` are added. **ADR_20260807_1500 was opened and is quoted directly** (ACCEPTED). Lifecycle authority is located (§3.3, §3.4) |
| CM-2 | The 2026-08-01 routing is the **primary** basis. AMB-2 is a **related** rename question, labelled [I] |
| CM-3 | The PKS proposal is cited only as **corroboration**, with its own status (a brainstorming proposal; only PMR-10 is ADOPTED) |
| CM-4 | R-40 A3 is removed. The no-move evidence is ADR_1722 Case 4 (PROPOSED) and the hexagonal baseline §11 "don't rename" (ACCEPTED) |
| CM-5 | EM-ARCH-002's boundary was **authorised by the PO/ARB**, with "**No lifecycle ownership**" quoted. The EM-IMPL-001 OperatingCore baseline (56 files) is added |
| CM-6 | `Domain/Election/Security` is described neutrally, [I]. The ARB question is phrased neutrally |
| CM-7 | The BallotCollection observation is reframed: conditional on purpose, and outside the **anonymity** scans |
| CM-8 | The vocabulary question is removed from the ARB question and assigned to the Knowledge Manager as a follow-up |
| CM-9 | The naming evidence is corrected (§2.2) |
| CM-10 | ADR_1722 "UNDECIDED" is at l.290 |
| CM-11 | The hexagonal baseline's "rev3" premise is checked (§3.4 (1)) |
| CM-15 | lint l.462 and schema l.116–121 are noted (§2.3) |
| **CF-1 (MAJOR; rev 3.1)** | The live ballot store is added. The test's "Election-owned" classification of the ballot store is recorded as conflict §3.4 (6). ARB Q4 is non-exhaustive, and Q5 asks how the test relates to D-214. CF-2 … CF-13 are not enacted (not authorised) |

## 1. Current state [V]
- **The schema:** 12 keys, unchanged since `faa8d61e2` (2026-06-27). It has one `code_path` string per key (EKS `parse_context_map`, `domain/briefing.py:260–276`). Its header "Mirrors the real bounded contexts in app/Contexts/ …" is no longer true.
- **Unmapped `app/Contexts` folders:**
  - Identity (70 files);
  - Organisation (41);
  - Platform (133);
  - ReferenceGeography (161);
  - Election (100).

  `app/Domain/Voting` (19) and `app/Application/Election` (70) are also outside the schema.

## 2. The four unambiguous contexts (accepted as a decision basis; not applied)

### 2.1 Proposed entries (descriptions from the ratified baseline §3, D-214; shortened only)
| Key | `code_path` | Description | Class |
|---|---|---|---|
| `identity` | `app/Contexts/Identity` | Platform identity: Person (registered people only), Account, login address, authentication, sessions, account lifecycle, `PersonRef` issuance and resolution, claims, bindings | Generic |
| `organisation` | `app/Contexts/Organisation` | The organisation's people and structure: organisation-local person records and profiles; affiliations and capacities (User, Member, Worker, Guest); **units; belonging and placement**; workspace grants; case grants once recorded locally. Decides no right (K-4); does not own membership truth (D-103) | Supporting |
| `platform` | `app/Contexts/Platform` | Organisations as tenants: organisation registry, database locator, platform status and `schemaState`, service-operation grant records, D-170 pending case-grant records | Generic |
| `reference-geography` (§2.2) | `app/Contexts/ReferenceGeography` | The shared official map: official reference units (`ReferenceUnitId`, minted once, never reused), revisions, approvals; its own stewardship roles. Release [DEF] (D-147) | Generic |

### 2.2 Key naming (CM-9 corrected)
**Evidence [V]:**
- **The key is also the folder name** `docs/knowledge/domains/<context>/` (META-NAMING l.37).
- **META-NAMING** (approved, authoritative) sets **filenames** to lowercase kebab-case. It sets no rule for keys.
- **Sibling value vocabularies use kebab-case:** `knowledge-types.yaml` (`ddd-discovery`, `context-map`); `knowledge-audiences.yaml` (`product-owner`).
- **Folder precedent:** `domains/adjudication/state-machines`.
- **Snake_case exists:** `knowledge-relationships.yaml` uses snake_case keys (`depends_on`, `derived_from`).

**[I]** The value vocabularies (the closest kin of a context key) are kebab-case. **[R]** `reference-geography`.

### 2.3 Implications when applied (after EKS-100; not now)
| Area | Path | Effect |
|---|---|---|
| Schema | `docs/knowledge/schema/bounded-contexts.yaml` | four entries; header corrected |
| Domain folders | `docs/knowledge/domains/<key>/` (META-NAMING l.37) | four folders with README cards, or a recorded exception |
| Portal | `portal/INDEX.md`; `portal/hubs/` (election and adjudication only) | optional hubs; INDEX mention |
| OWNERS | `docs/knowledge/_meta/OWNERS` | four rows (Q-6) |
| knowledge-lint | `scripts/knowledge-lint.php` l.298, l.410 (enum); l.446–449 (`boundary_consistency`); **l.462** (one authoritative document per topic per context); schema l.116–121 (allowed cross-context relationships) | additive; these rules gain effect once cards use the keys (CM-15) |
| knowledge-graph | `scripts/knowledge-graph.php` l.52, l.73–76 | new groups once cards use the keys; hyphenated keys are sanitised |
| Schema consumers | `knowledge-schema.yaml` l.9, l.43; `governed-registers.yaml` l.13 | file references only |
| EKS briefing | `eks:briefing --schema …` | the four become routable. `UNRESOLVED_PATH` becomes `MISSING_PACKAGE`, **so EKS-100 E-4 values would flip. Hence: after EKS-100** |
| EKS tests | `test_briefing.py:29` | no test uses these folders; run the suite on application |
| Guide | `developer_guide/eks_briefing/04_agent_integration.md` l.100 | update the unmapped list |
| Context-map validation | a product-side check: every `app/Contexts/*` and `app/Domain/*` folder is mapped or a recorded exception | its own story, RED first; location Q-5 |
| A′ / CLAUDE.md; packages; EKS-99; classifier | — | unchanged (`engineering-path:classify` does not read the schema) |

## 3. Election and Voting: code-to-context mapping analysis

### 3.1 The ratified model (not reopened) [V]
- **D-214** (record l.1464): "The PublicDigit Strategic DDD Baseline v1.1, revision 4, is RATIFIED … It adds no rule; the decision record governs where they differ."
- The baseline's status note (l.356–363): "It is the current context map."
- **Election** (baseline §3 l.93): election lifecycle: electorate, issuance, election committee and officers; the committee's acts within its competence (D-23). **Boundary [RAT]**; release [DEF] (D-146).
- **Voting** (l.94): anonymous ballots, "no voter link". Release [DEF]; BDR-12.
- **D-211:** Voting is Core; Election lifecycle is Supporting (BDR-08).
- **[V] The ratified baseline names no code folder.**

### 3.2 Prior routing and related records
- **Primary basis [V]:** AKT Part 2 (`architecture_legacy/knowledge_transfer/20260801_2105_akt_part2_programme_architecture.md`; status "AUTHORED, not ISSUED").
  - §2.2.1 l.135: "identifier collision across three near-homonyms".
  - **l.137:** "Routed, not enacted. *Which of the three is the bounded context, and what the other two are, is a modelling question for the ARB — not a YAML edit.* Do not 'fix' this by adding a key."
  - AKT Part 9 §5.2 (l.146) repeats the instruction.
- **Corroboration only [V]:** the PKS development proposal (`architecture_legacy/ai_architecture/documentation/pks/20260801_2231_pks_development_proposal.md`).
  - Its own header: "**BRAINSTORMING PROPOSAL.** Advisory. Adopts nothing, decides nothing" and "Generated — never authoritative without human review".
  - l.599 lists the three folders as a PMR-10 "near-miss": "the one inside the Deptrac perimeter has no key".
  - **It does not repeat "do not add a key".** Only PMR-10 is ADOPTED, not the document.
- **Related question [I]:** **AMB-2** in `docs/publicdigit/adr/ADR_20260813_1722_Architecture_Authority_And_Code_Placement.md` (status **PROPOSED**).
  - l.265: "`Election` vs `Elections` naming collision | a rename is an authority-affecting change".
  - l.290: "UNDECIDED".
  - **It is a two-name rename question, related to the AKT routing but not its continuation.** ADR_1722 does not cite AKT.
- **No ARB ruling answers either** (ARB rulings log and decision record searched).

### 3.3 The structures: evidence per structure (CM-1 added)

| Structure | Size / history [V] | Coupling [V] | What it is, with each source's own authority |
|---|---|---|---|
| **`app/Application/Election`** | 70 files, 36 commits; 2026-05-19 → 2026-10-15. Subfolders include Facades, Services, Capabilities, Deprecation, Security, BallotAuthorization, VoterVerification | referenced by **33** `app/` files outside it | **[V] Holds the lifecycle authority under an ACCEPTED ADR.** `ADR_20260807_1500` (**ACCEPTED**, Product Owner, 2026-08-06/07, opened): "`ElectionLifecycle` — the facade over `ElectionLifecycleEngineImpl` — is the single source of truth for election state. Production code makes election-state business decisions only by asking it." Both are in this folder (`Facades/ElectionLifecycle.php`, `Services/ElectionLifecycleEngineImpl.php`, `Services/ConstitutionalTransitionGuard.php`). ADR_1722 §5 l.174–176 (PROPOSED): "CURRENT AUTHORITY" |
| **`app/Models/Election`** (`Election.php`, 2 406 lines, 56 commits; plus ElectionMembership, ElectionOfficer, ElectionStateTransition, ElectionAuditLog, ElectionSecurityEvent) | — | referenced by **116** `app/` files | **[V]** The legacy Eloquent model, carrying the constitutional facts the engine computes from (ADR_20260807_1500 §"three generations in one model"). ADR_1722 §10 (PROPOSED): "Lifecycle authority is `Domain/Election` + `Application/Election` + `Models/Election`, corroborated by ACCEPTED `ADR_20260807_1500`". A **supporting** structure, not a context |
| **`app/Domain/Election`** | 109 files, 41 commits; from 2025-09 | referenced by 74 `app/` files | **[V]** The lifecycle domain (StateMachine, Constitution, Events, Replay, Services/ElectionLifecycleEngine port), **and** `Security` (68 namespace declarations). **[I]** Security covers voting-session security and trust (trust, legitimacy, device and IP evidence, divergence ledgers), including a `BallotAuthorization` part (CM-6). D-289: "Election is the live production system" [V] |
| **`app/Contexts/Election`** | 100 files, 15 commits; 2026-07-08 → 2026-08-19 | referenced by 1 `app/` file (AuditCleanup), 39 test files; reads `App\Models\Election` (3) | **[V]** The greenfield Election context:<br>• deptrac paths and layers (ADR-T7, **Accepted**);<br>• GreenfieldCoreArchitectureTest;<br>• PushB loop "Election reacts" (**FROZEN**);<br>• PB-004 (CLOSED);<br>• EM-ARCH-001 Model A operating core (**APPROVED PO/ARB**);<br>• **EM-ARCH-002 boundary authorised by the PO/ARB** ("Scope: Application orchestration only. Frozen Model A Domain Core unchanged … **No lifecycle ownership.**", registration l.7);<br>• EM-IMPL-001 OperatingCore baseline (56 files, ratified registration);<br>• WP-7 EPW (R-66 ACCEPTED).<br>**Its own ACL docblock disclaims lifecycle ownership** (`LegacyElectionExistenceAdapter.php:14–15`) |
| **`app/Contexts/Elections`** | 82 files, 24 commits; 2026-05-18 → 2026-10-26 | referenced by 19 `app/` files; uses `App\Domain\Election` (14 uses in 11 files) | **[V]** Electorate side (voter assignment, admission, eligibility, entitlement) and `Domain/Ballot` validation and cast authorisation. The schema key `elections` covers it. Governed by tests (VotingEntitlementSinglePointTest, VoterAdmissionDomainPurityTest). ADR_1722 l.193 (PROPOSED): not the Election BC "absent an explicit ADR" |
| **Live ballot store** (supporting; CF-1): `App\Models\Vote`, `Result`, `BaseVote`, `BaseResult`, `Code`, the Demo variants (`DemoVote`, `DemoResult`, `DemoCode`); the `votes`, `results` and `codes` tables; `app/Services/Voting` (7 files); `app/Services/RealVotingService.php`; `VoteController`, `Demo/DemoVoteController`, `DeligateVoteController` | — | **[V]** `use App\Models\Vote;` in 20 `app/` files, `Result` in 9, `Code` in 16 | **[V] Where anonymous ballots are actually stored and cast today.** `BaseVote.php` l.22 and l.45: "NO user_id in database (votes are anonymous!)". **[V]** MembershipElectionBoundaryTest l.65–77 classes these tables and models as **"Election-owned"**, while D-214 assigns ballots to **Voting** (§3.4 (6)). No ratified or accepted document places them in a context. **[I]** This is where the ADR-T11 anonymity invariant is exercised in production |
| **`app/Domain/Voting`** | 19 files, 1 commit (2026-05-11) | **no `app/` importer**; 3 test files | **[V]** A voting and quorum engine (`VotingEngine`, `QuorumCalculator`, quorum rules) and a "governance semantic" layer. **No authority associates it with either context.** **[I]** Its purpose (anonymous ballots vs named organ votes) is undetermined (§3.6) |

### 3.4 Conflicts and ambiguities [V/I]
1. **One context or two.** The hexagonal baseline §11 (**ACCEPTED**, 2026-11-13) says "`Election` and `Elections`: two modules of one bounded context (rev3 has a single Election context …)", with ballots in `Elections`.
   - **[V] Its premise does not hold** (CM-11): `publicdigit-strategic-ddd-baseline-rev3.md` is **PROPOSED** and lists Election and Voting as separate rows. D-214 ratified **revision 4**, which assigns ballots to **Voting**.
   - **[I]** On the strategic model, D-214 governs.
2. **Lifecycle authority vs the greenfield context.**
   - **[V]** ACCEPTED ADR_20260807_1500 puts election-state authority in `Application/Election` (facade and engine), over `Domain/Election` and `Models/Election`.
   - **[V]** `Contexts/Election`'s authorised boundary says "No lifecycle ownership", and its ACL disclaims it.
   - **[V]** The hexagonal baseline (ACCEPTED) calls `Contexts/Election` "the operating core: lifecycle, determinations, evidence windows". **That conflicts with both.**
3. **Tests versus placement.** MembershipElectionBoundaryTest treats `Contexts/Election`, `Contexts/Elections` and `Domain/Election` (and the `votes`/`results` tables) as "Election-owned". It does not include `Application/Election`. The placement ADR is PROPOSED.
4. **Classification labels.** The schema key `election` ("root domain", maturity "core") and the portal hub ("The core domain") vs D-211: Voting is Core, Election lifecycle is Supporting.
5. **Registry vs deptrac.** The deptrac-governed context has no key; the lifecycle authority (`Application/Election`) is in no registry key.
6. **The ballot store vs the ratified Voting context (CF-1).** **[V]** MembershipElectionBoundaryTest (l.65–77) classes the `votes`, `results` and `codes` tables, and `Vote`, `Result`, `BaseVote`, `Code` and their Demo variants, as "Election-owned". **[V]** D-214 assigns ballots to **Voting**, a distinct Core context. **[I]** The test encodes a pre-D-214 boundary reading for the ballot store; which governs the store's mapping is for the ARB.

### 3.5 The ten questions
| # | Question | Answer |
|---|---|---|
| 1 | Ratified contexts | Election (lifecycle) and Voting (anonymous ballots), D-214 [V] |
| 2 | Structures associated with each | **Election lifecycle authority:** `Application/Election` (facade, engine; ADR_20260807_1500 ACCEPTED), over `Domain/Election` and `Models/Election`. **Election greenfield (operating core, reaction, committee, EPW):** `Contexts/Election`, which disclaims lifecycle ownership. **Electorate:** `Contexts/Elections`. **Ballot / voting-related functions:** the **live ballot store** (`Models\Vote`, `Result`, `Code` and their tables; `Services/Voting`; `RealVotingService`; the vote controllers), `Contexts/Elections/Domain/Ballot`, `Application/Election/BallotAuthorization`, `Domain/Election/Security` (part). **Voting context:** no structure is associated with it by any ratified or accepted document. The ballot store is classed "Election-owned" by a test (§3.4 (6)). `Domain/Voting`: undetermined |
| 3 | Evidence | §3.3 |
| 4 | Ambiguous | conflicts §3.4 (1) to (3); the home of ballot functions; `Domain/Voting` |
| 5 | Legacy / transitional / greenfield | `Models/Election`: legacy model, live. `Application/Election` and `Domain/Election`: live lifecycle (D-289). `Contexts/Election`: greenfield. `Contexts/Elections`: live, test-governed. `Domain/Voting`: unreferenced |
| 6 | Mappings that would violate a decision or routing | adding a key for one folder ("do not 'fix' this by adding a key", AKT, authored not issued); treating `Contexts/Election` as the lifecycle owner (EM-ARCH-002 "No lifecycle ownership", authorised; ADR_20260807_1500 ACCEPTED); any move or rename (ADR_1722 Case 4 "STOP. Do not move", PROPOSED; hexagonal baseline §11 "don't rename", ACCEPTED) |
| 7 | Requires ARB modelling | §3.7 |
| 8 | PKS vocabulary decision (Knowledge Manager, after the ARB) | one key per context with several paths (needs a schema-format change **and** an EKS change) or keys per module; the labels of `election`/`elections`; owners |
| 9 | Unresolvable without a decision | 7 and 8 |
| 10 | Smallest next step | route §3.7 to the ARB, with Principal authority. Election and Voting stay unmapped |

### 3.6 Observation outside scope (reported, not acted on) [CM-7]
- **[V]** `app/Domain/Voting/ValueObject/BallotCollection.php:9` declares `array{voter: string, selection: string}`, and its values are sorted by voter.
- **[I] Whether this conflicts with the anonymity invariant depends on what the model is for:**
  - **if it models anonymous ballots**, the voter–selection link would conflict with ADR-T11 and with Voting's "no voter link" (D-214);
  - **if it models named organ or governance votes**, the link may be legitimate.
  - The folder's governance-semantic and quorum classes leave its purpose **undetermined** (ARB question (6)).
- **[V]** The folder lies outside the **anonymity** scans (GreenfieldCoreArchitectureTest and MembershipElectionBoundaryTest). Some app-wide architecture tests do cover it.
- **No backlog item is created** without the Principal's authorisation (Q-7).

### 3.7 The ARB question (ready for routing; not routed)
> "Under the ratified Strategic DDD Baseline v1.1 (D-214: **Election** = election lifecycle; **Voting** = anonymous ballots without voter link; distinct contexts), and on the 2026-08-01 routing ('which … is the bounded context … is a modelling question for the ARB — not a YAML edit'; related: AMB-2), please decide, **without requesting any move, rename, migration or refactoring**:
> 1. Which of `app/Application/Election`, `app/Domain/Election`, `app/Models/Election`, `app/Contexts/Election` and `app/Contexts/Elections` implement the **Election** bounded context?
> 2. Where does election-lifecycle authority currently reside? Is ADR_20260807_1500 (ACCEPTED: the `ElectionLifecycle` facade is the single source of truth) the governing statement, and how does it relate to `Contexts/Election`'s authorised boundary ('No lifecycle ownership') and the hexagonal baseline §11?
> 3. Which structures are implementation, legacy, transitional or compatibility structures?
> 4. Where do the ballot- and voting-related functions reside today? The list is non-exhaustive: the **live ballot store** (`App\Models\Vote`, `Result`, `BaseVote`, `Code` and Demo variants; the `votes`, `results` and `codes` tables; `app/Services/Voting`; `RealVotingService`; the vote controllers), `Contexts/Elections/Domain/Ballot`, `Application/Election/BallotAuthorization`, parts of `Domain/Election/Security`.
> 5. Which of those functions belong to **Voting** under D-214, given that `MembershipElectionBoundaryTest` currently classes the ballot store as Election-owned?
> 6. What is the architectural status and purpose of `app/Domain/Voting` (anonymous ballots, or named organ votes)?
> 7. How should the identified structures be mapped once decided? (The **PKS vocabulary representation** then follows as a Knowledge Manager decision, subject to the Principal. It is not asked of the ARB, CM-8.)"

**[R]** Route it with the Principal's authority. Election and Voting stay unmapped in the schema until it is answered.

## 4. Alternatives considered (Election)
| Alternative | Why not |
|---|---|
| Add a key for `app/Contexts/Election` | AKT routing; it would also map a context that disclaims lifecycle ownership |
| Map `election` to another folder | changes an existing key's meaning before the ARB answers |
| A new strategic decision | withdrawn: D-214 already decided the model |
| Consolidate or move folders | ADR_1722 Case 4 (PROPOSED); hexagonal baseline §11 (ACCEPTED) |

## 5. Open decisions
- **Q-1:** timing: after EKS-100 closes (settled; confirm).
- **Q-2:** the `reference-geography` key.
- **Q-3:** `app/Contexts/Geography` (71 files; no row in the ratified baseline).
- **Q-4:** authorise routing §3.7 to the ARB.
- **Q-5:** where the context-map validation check lives.
- **Q-6:** owners for the four OWNERS rows.
- **Q-7:** file the §3.6 observation as a PublicDigit backlog item.

## 6. Confirmation
Nothing applied: schema, OWNERS, domain folders, portal, guide 04, CLAUDE.md, the EKS code and tests, the architecture tests, EKS-100 and all code are unchanged. Nothing was moved, renamed or refactored. The ARB question has not been routed.
