# PKS context-map correction: proposal (from EKS-102; not applied)

| Field | Value |
|---|---|
| **Status** | **PROPOSAL · NOT APPLIED · NOT RATIFIED.** Under the Principal's commission "EKS-102 Closure and PKS Context-Map Proposal" (2026-11-28): "approve the preparation of a bounded context-map correction proposal, not the modification of `bounded-contexts.yaml` itself" |
| **Subject** | `docs/knowledge/schema/bounded-contexts.yaml`: product knowledge (PKS), a controlled vocabulary owned by the **Knowledge Manager** (OWNERS: "Edit `schema/*.yaml` (vocabularies) — Knowledge Manager") |
| **Prepared by** | Claude Code (Opus 5.5); not independent |
| **Placement** | beside the EKS-102 report (EKS proposal convention); `doc-placement` exit 2 recorded. **[I]** As PublicDigit knowledge, a final home under `docs/publicdigit` may be preferred; the Principal decides |
| **Labels** | [V] verified · [I] inference · [P] Principal judgement · [R] recommendation |
| **Baseline** | HEAD `a33fdc576` |

## 1. Current state [V]
- **The schema** has 12 keys and is unchanged since `faa8d61e2` (2026-06-27). Its header says it "Mirrors the real bounded contexts in app/Contexts/ (+ root app/Domain/Election)". **That is no longer true.**
- **Keys with a `code_path`:** membership, governance, adjudication, contestation, **elections** → `app/Contexts/Elections`, **election** → `app/Domain/Election`, geography, committee, finance, trust, shared. `global` has none.
- **The schema has no owner field.** Ownership lives in `docs/knowledge/_meta/OWNERS`.

**Folders under `app/Contexts/` with no key:**

| Folder | Tracked files | First commit | Last commit | Strategic baseline v1.1 (PROPOSED; consolidates D-173 …) |
|---|---|---|---|---|
| `Identity` | 70 | 2026-11-13 | 2026-11-27 | **Identity**: platform identity (Generic) |
| `Organisation` | 41 | 2026-11-19 | 2026-11-27 | **Organisation**: the organisation's people and structure (Supporting) |
| `Platform` | 133 | 2026-11-12 | 2026-11-27 | **Platform (tenancy)**: organisations as tenants (Generic) |
| `ReferenceGeography` | 161 | 2026-11-13 | 2026-11-16 | **Reference Geography**: the shared official map (Generic; D-31) |
| `Election` | 100 | 2026-07-08 | 2026-08-19 | see §2: **not 1:1** |

All five postdate the schema. **[I] The gap is schema staleness, not a deliberate exclusion.** No record of exclusion was found.

**Consumers of the schema [V]:**
- **`scripts/knowledge-lint.php`** (l.298, l.410) validates the `bounded_context` frontmatter against the keys. Adding keys is additive.
- **The EKS briefing** (npm `eks:briefing --schema …`) routes paths to contexts.
- **EKS tests** (`test_briefing.py:29`) use the real schema as a fixture. **No test depends on the five unmapped folders** (grep).
- **`developer_guide/eks_briefing/04` l.100** lists the unmapped folders.
- `knowledge-schema.yaml` and `governed-registers.yaml` reference the file.
- **OWNERS** has no rows for Identity, Organisation, Platform or Reference Geography. It has one "elections / election" row.

## 2. The Election taxonomy [V unless marked]

| Structure | Files | Origin | Content (namespaces) | Coupling |
|---|---|---|---|---|
| `app/Domain/Election` | 109 | root, pre-Contexts | Security (68 namespace declarations), Events, StateMachine, Constitution, Projection, Replay | **imported by 74 files** outside it |
| `app/Contexts/Elections` | 82 | 2026-05-18, "Phase B.1: Election-Only Policy Decision Layer" | voter eligibility policies, ballot, value objects, commands | imports `App\Domain\Election` (14) and legacy models |
| `app/Contexts/Election` | 100 | 2026-07-08, PB-004 "Election reaction slice"; 2026-08 EM-IMPL-001 "Election OperatingCore" | `Domain\OperatingCore` (events, ports, policies) | self-contained (263 internal uses); **imported by 1 file** (`AuditCleanup`) |

**The strategic baseline** (PROPOSED) names **two** contexts here:
- **Election** (election lifecycle: electorate, issuance, election committee; Supporting; BDR-08; [DEF]);
- **Voting** (anonymous ballots, no voter link; BDR-12; [DEF]).

Neither maps one-to-one onto the three code structures.

**[I] Findings:**
1. The three structures are **not three names for one thing**. They are a legacy root domain (security, state machine), a policy/ballot layer, and a newer operating-core increment.
2. The canonical **domain** identities (Election lifecycle, Voting) are **[DEF]**, deferred in the baseline. **A canonical mapping cannot be derived from the repository without a strategic decision.**
3. The schema allows **one** `code_path` per key (EKS `parse_context_map`; one string). Mapping one context over two folders would need a **schema-format and EKS change**, which is not authorised.

## 3. Proposal [R]

### 3.1 The four unambiguous contexts: proposed entries

| Key (proposed) | Label | `code_path` | Description (from baseline §3) | Maturity |
|---|---|---|---|---|
| `identity` | Identity | `app/Contexts/Identity` | Platform identity: Person (registered), Account, login address, authentication, sessions, `PersonRef` issuance | [P] |
| `organisation` | Organisation | `app/Contexts/Organisation` | The organisation's people and structure: organisation-local person records, profiles, affiliations and capacities | [P] |
| `platform` | Platform (tenancy) | `app/Contexts/Platform` | Organisations as tenants: registry, database locator, platform status, service-operation grant records | [P] |
| `reference_geography` *(naming: Q-2)* | Reference Geography | `app/Contexts/ReferenceGeography` | The shared official map: reference units, revisions, approvals (D-31) | [P] |

- **Owners:** OWNERS rows are needed (Knowledge Manager / Principal). The schema itself carries none.
- **The header comment** is corrected to match.

### 3.2 Election: no mapping proposed; a decision is needed first
- **[R]** Leave `app/Contexts/Election` **unmapped** until the Principal decides how Election lifecycle and Voting (baseline, [DEF]) relate to the three structures. Options for that decision:

| # | Option | For | Against |
|---|---|---|---|
| EL-1 | A new key for `app/Contexts/Election` (e.g. `election_operating_core`) | quick; routable | names a **folder**, not a domain context; contradicts the baseline's two-context model; proliferation |
| EL-2 | Fold it under the existing key `election` | one Election context | needs multi-path keys (a schema format change **and** an EKS change), not authorised; `election` currently means the legacy root |
| EL-3 | **Decide the Election/Voting context model first** (strategic DDD), then map all three structures accordingly | correct order (Business → DDD → architecture) | slower; Election briefings stay `UNRESOLVED_PATH` meanwhile |

- **[R] EL-3.** Until then, record the unmapped folder as a known, reasoned gap. Guide 04 already lists it.

### 3.3 Related question (not one of the five)
`geography` → `app/Contexts/Geography` (last change 2026-05-14, "Regional/administrative units"). The baseline names **Reference Geography** as the context and does not list a separate "Geography". **[P] Whether `app/Contexts/Geography` is legacy or a separate context** should be settled with ReferenceGeography's key (Q-3).

## 4. Implications if later applied (not now)

| Area | Effect |
|---|---|
| knowledge-lint | four new valid `bounded_context` values; additive; no existing document breaks |
| EKS briefing | the four contexts become routable. **Refusals change from `UNRESOLVED_PATH` to `MISSING_PACKAGE`.** This changes the reasons EKS-100 observes (E-4): **apply between cohort tasks, with the change recorded in the observation document, or after EKS-100 closes** (Q-1) |
| EKS tests | none expected to break (no test uses these folders). The suite is run on application |
| Guide 04 l.100 | update the list of unmapped folders |
| OWNERS | four rows (to assign) |
| A′ / CLAUDE.md | **no change** |
| Packages | **none created**; EKS-99 stays HELD |

**Application, when authorised:** its own story, test-first.
- **RED:** a product-side fitness check that every `app/Contexts/*` folder is either mapped or listed as a reasoned exception (Election, pending EL-3).
- **GREEN:** the four schema entries.

**[I]** That check belongs to the **product** (PKS), not to the product-independent EKS. Its location is a further question (Q-5).

## 5. Alternatives considered

| Alternative | Why not |
|---|---|
| Map all five now, Election by folder name | assumes a canonical structure the evidence does not support (§2) |
| Consolidate the three Election structures | a code migration; not authorised; R-40 A3 (no moves) |
| Do nothing | leaves four live contexts permanently unroutable and the schema header false |
| Map only during EKS-102 | not authorised (proposal only) |

## 6. Risks and unresolved questions
- **R-1:** applying during EKS-100 shifts refusal reasons (mitigated by Q-1's timing).
- **R-2:** keys chosen now become references in knowledge cards and packages (a renaming cost later). Hence Q-2.
- **R-3:** the Election mapping is deferred, so Election work stays unroutable.

**Principal decisions required:**
- **Q-1:** timing: after EKS-100 closes, or between cohort tasks with a recorded note?
- **Q-2:** key naming for Reference Geography (`reference_geography` / `referencegeography` / `reference-geography`). Existing keys are single lower-case words.
- **Q-3:** `app/Contexts/Geography`: legacy or a separate context?
- **Q-4:** the Election/Voting context model (EL-3): commission a strategic DDD decision?
- **Q-5:** where the product-side "every folder mapped or excepted" check lives (`tests/Architecture` PHP, or `pks/`).
- **Q-6:** owners for the four OWNERS rows.

## 7. Confirmation
Nothing applied: `bounded-contexts.yaml`, OWNERS, guide 04, CLAUDE.md, the EKS code and EKS-100 are unchanged.
