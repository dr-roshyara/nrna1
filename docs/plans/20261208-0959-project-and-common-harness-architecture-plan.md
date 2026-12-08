# Plan: central engineering harness and project-specific harnesses (product-ready)

**Created:** 2026-12-08 09:59 · **Last Updated:** 2026-12-08 (revision 4) · **Status:** PROPOSED. Awaiting EP-01 approval and Principal decisions D1–D13. Nothing is authorised.

**Inputs:**
- `docs/eks/architecture/brainstorming/20261208_0957_ddd_principal_architect_review_nrna1_vs_dgx_claude_plugins.md` (commit `07e6325a9`): review of the nrna1 harness vs. dgx-claude-plugins.
- "Central Engineering Harness + Project-Specific Harness Factory" (pasted 2026-12-08; not stored).
- `docs/eks/architecture/brainstorming/20261208_1010_principal_ddd_proposal_consolidating_eks_pks_knowledgeos_harness.md` (not committed; its diagrams were lost on export).
- "Commercial product ecosystem: EKS, PKS, KnowledgeOS as products; local harnesses; API-first" (pasted 2026-12-08; not stored).

**Revisions:**
- rev 1: two contexts.
- rev 2: Factory proposal.
- rev 3: two planes and knowledge-to-capability mapping.
- rev 4: commercial product direction integrated. The product ecosystem is the **long-term target**. This plan stays the **first, local, evidence-producing step** toward it.

Engineering briefing: skipped — not a product change; the intended paths are harness, governance and documentation paths, none under `app/` (the briefing covers the production-code paths of one bounded context).

---

## 1. Objective

**Long-term business direction (Principal, 2026-12-08, to be confirmed as D11):**
- EKS, PKS and KnowledgeOS become **commercial knowledge products**.
- Customers run **local execution environments** (central harness + project harnesses) that consume them through versioned contracts.

**This plan's objective:** reach that direction without building a platform before it is proven. Concretely:

1. Build a **two-level harness** that runs locally today:
   - **Central level:** versioned policies + reusable capabilities.
   - **Project level:** each repo adopts a pinned central version and adds its own rules.
2. Define the **contracts between knowledge and execution as versioned schemas that work without a transport.** They are files today and can become API payloads later, unchanged.
3. Prove it in two pilots. Extract the Factory from them.
4. Leave **productisation** (servers, APIs, tenancy, identity, licensing, billing) to a **separate commercial gate** with its own decision and plan.

**Guiding principles:**
- *Knowledge products are independent. Execution is local. Integration is contract-based.*
- *The central level supplies process and minimum policy; the project decides what is acceptable.*
- *Evidence returns only as proposals.*
- *The Factory generates a harness, never a project's business architecture.*

## 2. Background

### 2.1 Earlier findings (rev 1–3, condensed)

- **Adopted:**
  - process vs. policy;
  - exists ≠ adopted ≠ verified;
  - control types;
  - no shared kernel;
  - security first;
  - strengthen but never silently weaken central policy;
  - rule separated from enforcement;
  - ownership zones;
  - detected vs. verified;
  - pinned versions;
  - update proposals;
  - compliance from evidence;
  - two planes (knowledge / execution);
  - R-101 ownership (PKS product truth, EKS reusable, KnowledgeOS lifecycle);
  - knowledge-to-capability mapping;
  - the Factory never makes discoveries authoritative.
- **Corrected:**
  - Factory only after two hand-built pilots.
  - No copied rule text.
  - Consume existing work: EKS-123 (empty-PKS start), `docs/knowledge/_meta/lifecycle.md`, R-42 lineage, `engineering/` three layers, plugin `bootstrap`/`scaffold-harness`.
  - The harness never waits on KnowledgeOS theory.
  - Context-map placement is PENDING (ADR:OQ-2).

### 2.2 Review of the commercial-ecosystem proposal

**Adopt:**

1. **Independent knowledge products, local execution, contract-based integration.**
   - It keeps customer code, credentials and execution local.
   - It keeps the knowledge products free of Claude-specific concepts: Claude agents, skills and hooks live in the **harness adapter layer**.
   - This is consistent with HD-1 (two planes) and HD-15 (adapters).
2. **The central harness is the default integration and enforcement point.**
   - It is the single holder of credentials and the single egress to knowledge products.
   - Project harnesses get only narrowly scoped direct access.
3. **Retrieved knowledge has labels:** *authoritative instruction · contextual knowledge · suggestion · unverified evidence*. Retrieval never makes a document an instruction.
4. **An execution-context record:** which EKS, PKS, KnowledgeOS, central and project versions influenced each task. This is the auditability backbone, and it turns HD-14's "compliance from evidence" into a concrete artefact.
5. **A project harness can never write authoritative EKS/PKS knowledge;** it submits proposals (= HD-9).
6. **Modular applications, not microservices.** The OpenAPI contracts come later.

**Correct:**

1. **Productisation is a separate gate, not a phase of this plan.** The repository's own finding (`engineering/verification/reports/2026-08-01-multi-domain-repository-finding.md:21`): *"Productization is a commercial gate. Domain existence is a strategic-design fact."*

   Today's evidence on maturity:
   - EKS is a hexagonal Python CLI (`scripts/knowledgeos/governance/engineering_path/{domain,application,adapters}`) plus Markdown packages.
   - PKS is YAML and specifications (`pks/engineering-path/`).
   - KnowledgeOS is a **theory lane under a frozen rulebook**.
   - None has a server, API, tenant model or second user.

   R-37 defines maturity L5 as *"routine use proves capability"*; that has not been reached. **The proposal's sequence (API contracts → Central Harness → Factory → pilots → commercial) would design servers and APIs before any local value is proven.** This plan reverses it: local pilots first, contract schemas in parallel, productisation gated.
2. **"API-first" should mean contract-first, not server-first.** The published languages this plan already defines are the future API payloads:
   - Project Profile;
   - capability entry;
   - knowledge reference with label;
   - execution-context record;
   - knowledge-change proposal.

   Version them as JSON Schema now, carried as files. EKS already has an `adapters/` layer, so an HTTP or MCP adapter is an additive change later. (For the Claude adapter, MCP servers are the natural connector.)
3. **Product independence is overstated.** "EKS without PKS" works only for method knowledge. EKS's *engine* refuses without product rules (R-101; EKS-123: *"EKS refuses without product rules"*). Commercially, EKS standalone is a *method library*; its decision engine needs a PKS (or an equivalent customer-supplied profile). KnowledgeOS as a standalone product has **no implementation yet**. **The value proposition of each product is a business hypothesis to validate, not an architecture fact.**
4. **IP, licensing and confidentiality become critical (new D12):**
   - nrna1 is a **public GitHub repository with an MIT licence** (`composer.json` `"license": "MIT"`). Everything already pushed is world-readable under MIT. Any further commercial IP committed here is published the same way.
   - `dgx-claude-plugins` is **organisation-internal**. Reusing its content in a personal commercial product may conflict with the organisation's rights; that needs checking before reuse. (This is a flag, not legal advice.)
   - The product name "Claude Central Harness" uses a third-party trademark. Use a neutral product name; "Claude" stays only as the *adapter* name.
5. **The trust model is missing:**
   - **Knowledge pulled from a remote product into an agent's context is untrusted input** (prompt-injection and supply-chain risk). It must be signed or verified, version-pinned, and labelled (Adopt 3).
   - **Outbound data** (evidence, project context) may carry source code or personal data. For PublicDigit in particular, evidence must never carry voter data or anything that could link a voter to a vote (ADR-T11). Data minimisation and customer-side filtering come before any upload.
6. **"Central Harness as a local application" conflicts with PD-12** (no background daemons, no autonomous mutation) as it applies in nrna1 today. Locally, the central harness starts as **a pinned plugin package + a CLI**, not a daemon. A resident service would need its own decision.
7. **SaaS-first vs. self-hosted (the proposal's open question) is premature.** Recommendation: **do not decide now.** Keep the contracts transport- and host-neutral, which preserves both options. Decide at the productisation gate, using customer evidence.
8. **The commercial plan belongs in its own document.** The proposed "Product Ecosystem Architecture v1.0" (context map, ownership, deployment, API boundaries, trust model, licensing, roadmap) is the right artefact, but it is a **business and product strategy record**, not an engineering plan. Its placement (cross-product, research) resolves to **PENDING (ADR:OQ-2)**, like the context map (D10).

## 3. Target architecture

### 3.1 Long-term target (productisation gate; not built by this plan)

```
 COMMERCIAL KNOWLEDGE PRODUCTS (cloud or customer-hosted: decided at the gate)
   EKS (methods, patterns, capability catalogue) · PKS (per product: domain, architecture,
   stack, authority) · KnowledgeOS (lifecycle, provenance, authority)
   + identity / tenancy / entitlement · versioned, immutable knowledge releases
                    ▲ versioned contracts (same schemas as below, over HTTP/MCP)
 CUSTOMER-LOCAL EXECUTION
   Central harness (single credential holder and egress; policies; capability packages;
   Factory module) → Project harnesses (project rules, gates, evidence)
```

### 3.2 What this plan builds (local, file-based)

```
 KNOWLEDGE PLANE (existing lanes; consumed, never redesigned here)
   PKS (pks/, per product) · EKS (engineering_path CLI, R-101) · KnowledgeOS (lifecycle.md, ES-006.1 today)
        │ Project Profile        │ method knowledge          │ status/authority rules
        ▼ (schema v0, file)      ▼ (referenced)              ▼
 EXECUTION PLANE
   Engineering Enablement (owner: D1): central policies · capability registry + pinned
   packages · Claude/GitHub/GitLab adapters (ACL) · Factory (later, extracted)
        │ pinned version + generated settings/manifest
        ▼
   Project harness (per repo): project rules from PKS · local gates · exceptions ·
   evidence: execution-context record (.harness/, one owner)
        │
        └─► knowledge-change proposals to PKS/EKS (lifecycle.md), never direct writes
```

The contract schemas in 3.2 are designed so that 3.1 can carry them unchanged.

## 4. Scope

**In scope:**
- the decisions;
- canonical discovery;
- the context map;
- central policies v0;
- **five contract schemas v0** (Project Profile, capability entry, labelled knowledge reference, execution-context record, knowledge-change proposal);
- two hand-built pilots;
- Factory extraction;
- update proposals.

**Out of scope:**
- **Productisation:** servers, OpenAPI services, identity/OIDC, tenancy, entitlements, licensing, billing, onboarding, monitoring, SaaS vs. self-hosted. These go to a separate gate and plan (Phase 6).
- The business strategy document. It is its own record (D10).
- `.env.back*` exposure (priority 0, separate story).
- EKS/PKS consolidation and KnowledgeOS theory (their lanes).
- EKS-123 design.
- A compliance dashboard.
- Non-Claude agent platforms.

## 5. Risk tier

`npm run engineering-path:classify`, run 2026-12-08 09:59, on the nrna1 paths:

| Tier | Path | Classifier reason |
|---|---|---|
| **R3** | `.github/workflows/greenfield-merge-gate.yml` | enforcement points and secrets |
| R2 | `.claude/CLAUDE.md`, `.claude/settings.json` | engineering governance and AI runtime binding |
| R1 | `.claude/scripts/db-safety-check.sh` | local tooling |
| R0 | `docs/plans/*`, `engineering/architecture/adr/ADR-AIP-LOG-Platform-Rulings.md` | documentation |

**Overall: R3.** Principal approval is required before implementation.
- Phases 1–2 are R0.
- Later phases are reclassified with their exact paths.
- New repositories (central, Bhumi Market, product repos) lie outside this classifier; their governance follows D1/D12.

## 6. Design decisions (proposed)

| ID | Decision | Source |
|---|---|---|
| HD-1 | **Two planes:** knowledge (PKS, EKS, KnowledgeOS) and execution (Engineering Enablement + project harnesses); neither takes over the other's responsibilities | rev 3 |
| HD-2 | **Ownership:** PKS = product truth; EKS = reusable knowledge, never a project's decisions; KnowledgeOS = legitimacy and lifecycle, not architectural correctness | R-101 |
| HD-3 | The **Project Profile** is PKS's published language. For nrna1 it extends `pks/`; for a new project it starts empty and grows through EKS-123's refusal mechanism | R-101; EKS-123 |
| HD-4 | **Knowledge-to-capability mapping:** each capability declares implements + version, applicability, dependencies, permissions, platform, verification, evidence. Extends R-42 lineage; no source → not registered | rev 3; R-42 |
| HD-5 | **One capability registry, in the execution plane.** The plugin marketplace is one distribution channel | rev 3 |
| HD-6 | **Distribution:** pinned versioned packages; generated settings and manifests as local snapshots; rule text referenced, not copied | rev 2–3 |
| HD-7 | **Policy format and precedence:** law/organisation → mandatory central → project strengthening → exception (scope, expiry, approver) | rev 2 |
| HD-8 | **Two maturity dimensions:** knowledge = `lifecycle.md` status + authority (existing); control = specified → … → verified incl. failure modes (only if Phase 1 finds no equivalent) | rev 3 |
| HD-9 | **Evidence flows back only as proposals** | rev 3; ecosystem §5 |
| HD-10 | **The central level holds no project literals;** enforced by a test | rev 1 |
| HD-11 | Hook **mechanisms** may be central; **activating** a new hook needs an evidence-backed Principal act | STANDARDS_INDEX:62 |
| HD-12 | **Factory extracted** after two pilots: an application service in a modular monolith, deterministic | rev 2–3 |
| HD-13 | **Factory authority:** proposal + dry-run → human approval → write; never writes project-owned files | rev 2 |
| HD-14 | **Updates are proposals.** Compliance = evidence that controls executed, recorded in the execution-context record (HD-19) | rev 2; ecosystem §6 |
| HD-15 | **Adapters added incrementally:** Claude + GitHub first. Knowledge products and contracts contain **no Claude-specific concept** | rev 3; ecosystem §7 |
| HD-16 | **Two-project rule** before anything enters the central baseline | ES-006.1 |
| HD-17 | **Contract-first, transport-neutral:** the five schemas (§4) are versioned JSON Schema, carried as files now and as API payloads later without change. No server before the productisation gate | ecosystem §4 (refined) |
| HD-18 | **The central harness is the single integration point:** it holds credentials and is the only egress to knowledge products; project harnesses get scoped access only. Locally it is a pinned plugin package + CLI, **not a daemon** (PD-12) | ecosystem §2, §5 |
| HD-19 | **Execution-context record per task:** central/project harness versions, PKS/EKS/KnowledgeOS releases used, capabilities run, evidence refs. No personal data; for PublicDigit, nothing that could link a voter to a vote (ADR-T11) | ecosystem §6 |
| HD-20 | **Labelled, verified knowledge:** every retrieved item carries `authoritative \| contextual \| suggestion \| unverified` plus a source version, and is treated as **data, not instructions**, unless authoritative and verified | ecosystem §4; trust model |
| HD-21 | **Productisation is a separate commercial gate** (Phase 6). Entry needs: both pilots verified, a validated business case, D11/D12 settled, and a trust and data-protection design | 2026-08-01 finding; R-37 |

## 7. Initial classification of existing assets (verify in Phase 1)

Key: **C** = central · **S** = split (central mechanism + project configuration) · **P** = project · **K** = knowledge plane / future product · **R** = retire.

| Asset | Source | Class | Note |
|---|---|---|---|
| ES-001…006, Decision Model, DDD Tactical Governance Principles | nrna1 `engineering/` | K (future EKS content) → C policies reference it | product-independence to be checked; MIT/public status matters for commercial use (D12) |
| `engineering_path` CLI (`domain/application/adapters`) | nrna1 | K (EKS engine) | the future API/MCP adapter attaches to `adapters/` |
| `pks/engineering-path/` | nrna1 | K (PublicDigit PKS) | first Project Profile source |
| KnowledgeOS theory lane | nrna1 `docs/knowledgeos/` | K (future product) | not consumed by this plan beyond `lifecycle.md` |
| `db-safety-check`, `project-knowledge-guard`, `session-write-guard`, `inject-context`, session logger/reminders, `dev-guide-reminder` | nrna1 | S | central mechanisms + project configuration |
| discipline / DDD / placement / context-route reminders, status/TODO sync, KnowledgeOS trigger, EKS briefing reminder, `kos-*`, `role-*` | nrna1 | P / K | — |
| husky, `composer merge-gate`, `.github/workflows/*` | nrna1 | P | named in the profile |
| `permissions.deny` | both | S | central baseline + project additions |
| `git-secure`, `review-loop`, `task-flow`, `bootstrap`, `app-harness`, `devcontainer`, `validate.sh` | plugins (organisation) | C candidates | **reuse depends on D12** (organisation IP); `git-secure` needs a GitHub adapter |
| `~/.claude/commands/*.md` | user home | R | stale copies |

## 8. Phases (each needs its own approval)

**Phase 0 — Principal decisions (blocking).** D1–D13 (§9). Then the Principal act under R-37/R-38 (D5).

**Phase 1 — Canonical discovery (R0, read-only)**
- [ ] Product-independence of `engineering/` (list the PublicDigit terms)
- [ ] Registry: extend R-42 or a new execution-plane registry; compare with `marketplace.json`
- [ ] Control-maturity equivalent (R-37 L5, OQ instruments)
- [ ] Hook acts after STANDARDS_INDEX:62
- [ ] EKS-123 order and status
- [ ] Claude Code facts (current documentation): plugin hooks, version pinning, `.claude/rules/`, MCP server configuration per project
- [ ] Inventory what is already public under MIT, as input for D12

**Phase 2 — Context map, central v0, contract schemas v0 (R0)**
- [ ] Context map v1 (placement PENDING → D10)
- [ ] Decision record(s) for HD-1…HD-21, numbered by the governing register
- [ ] Central policies v0 (≤ ~8), each mapped to an EKS/ES source
- [ ] **Five contract schemas v0** (HD-17): Project Profile · capability entry · labelled knowledge reference (HD-20) · execution-context record (HD-19) · knowledge-change proposal. Each with a validation test
- [ ] nrna1 Project Profile drafted as an extension of `pks/`

**Phase 3 — Two hand-built pilots (no Factory, no server)**
- [ ] **3a Bhumi Market (greenfield):** declared profile (D9); harness by hand; every manual step recorded; leak test (no PublicDigit term); execution-context record written per task
- [ ] **3b nrna1 (migration, R1–R2; reclassify first):** `db-safety-check` as central mechanism + nrna1 profile. RED including failure modes; GREEN with unchanged behaviour; developer guide; execution-context record
- [ ] Compare 3a and 3b: what repeated, and what was project-only?

**Phase 4 — Factory MVP, extracted:** `discover` · `profile validate` · `generate --dry-run` · `verify` · `drift-check`. No autonomous writes.

**Phase 5 — Lifecycle and knowledge loop:** update proposals; evidence → proposals to PKS/EKS; a third project.

**Phase 6 — Productisation gate (NOT planned here; its own decision and plan).** Entry criteria: HD-21. Its plan would cover:
- the business case and customer validation;
- SaaS vs. self-hosted;
- OpenAPI/MCP adapters over the Phase 2 schemas;
- identity, tenancy, entitlements, licensing;
- signed knowledge releases;
- the data-protection design;
- product naming;
- repository and IP structure.

## 9. Decisions for the Principal

| # | Question | Recommendation / status |
|---|---|---|
| D1 | Owner of Engineering Enablement (the central repo) | **Open.** With D11 this becomes "which legal and product entity owns it" |
| D2 | Distribution | Reported as chosen: hybrid; refined in HD-6. **Confirm** |
| D3 | Factory authority | Reported as chosen: human approval (HD-13). **Confirm** |
| D4 | Platforms | Reported as chosen: multi-platform; HD-15 (Claude + GitHub first). **Confirm** |
| D5 | Open the programme under R-37/R-38 | Needs an explicit Principal act |
| D6 | Updates | Reported as chosen: proposals (HD-14). **Confirm** |
| D7 | Pilots | Reported as chosen: both; recommended sequentially (3a then 3b). **Confirm** |
| D8 | Push these inputs and this plan to public `origin`? | Now tied to D12: commercial strategy in a public MIT repo is published strategy |
| D9 | Bhumi Market: declared profile, or EKS-123 empty-PKS start ahead of its order? | Recommend a declared profile |
| D10 | Placement of the context map and of "Product Ecosystem Architecture v1.0" | Both PENDING (ADR:OQ-2); escalate |
| **D11** | **Confirm the business direction:** EKS, PKS and KnowledgeOS as commercial products, consumed by customer-local harnesses | **Principal.** Record it like the 2026-11-16 product-positioning entry |
| **D12** | **IP and licensing:** (a) keep developing commercial EKS/PKS/KnowledgeOS code in public MIT nrna1, or move it to a private repo first? (b) may organisation-internal `dgx-claude-plugins` content be reused? (c) a product name without third-party trademarks | **Decide before more commercial IP is committed; seek appropriate advice for (a) and (b)** |
| **D13** | SaaS-first vs. self-hosted | **Defer to the Phase 6 gate**; HD-17 keeps both open |

## 10. Progress

- rev 1–3: see the earlier entries (two contexts; Factory; consolidation, EKS-123, `lifecycle.md`, R-42; placement PENDING).
- rev 4: commercial ecosystem proposal integrated. Productisation separated as a gate (HD-21); contract-first schemas (HD-17); central harness as single integration point, not a daemon (HD-18); execution-context record (HD-19); labelled, verified knowledge (HD-20); D11–D13 added. Facts found:
  - EKS is already hexagonal (`adapters/`);
  - nrna1 is public and MIT-licensed;
  - the repository's own finding "productization is a commercial gate".

  Nothing implemented; nothing committed.

## 11. Risks

| Risk | Mitigation |
|---|---|
| Building SaaS infrastructure before local value is proven | HD-21 gate; no server before Phase 6 |
| Commercial IP published under MIT in a public repo | D12 before further commits; D8 before any push |
| Organisation-IP conflict from reusing `dgx-claude-plugins` | D12(b) before reuse |
| Prompt injection or poisoned knowledge from remote products | HD-20 labels + verification; pinned releases |
| Personal data or voter-linkable data in evidence | HD-19 data minimisation; ADR-T11 |
| Second-system effect; duplicate concepts | HD-12; consume EKS-123, R-42, `lifecycle.md` |
| The harness waits on KnowledgeOS theory | it depends only on the operating lifecycle |
| Product delivery displaced (WP-7C → WP-8 → EPIC-005) | small, separately approved phases |

## 12. Open questions

D1–D13. Also:
- **Q11:** Store the two pasted proposals as input records? Placement follows D10.
- **Q12:** Re-export the lost diagrams of the 1010 proposal?
- **Q13:** Is MCP the intended Claude-adapter transport for knowledge products? Verify in Phase 1; decide at Phase 6.

## 13. Next actions

1. Principal: D11 (direction) and **D12 (IP/licensing) first**, then D1–D10; approve or amend this plan (EP-01, R3).
2. Open the `.env.back*` security backlog story.
3. After approval: Phase 1 only.

## Traceability

Supersedes rev 1–3 of this file (ES-004.2 living plan).

- **Inputs:** `07e6325a9`; the Factory proposal and the ecosystem proposal (both pasted 2026-12-08); `20261208_1010_principal_ddd_proposal_consolidating_eks_pks_knowledgeos_harness.md`.
- **Rulings and standards:** R-37, R-38, R-42, R-101 · ES-004.2, ES-005.4, ES-006.1 · PD-12 · ADR-T11 · ADR:OQ-2.
- **Repository references:** `engineering/README.md` · `STANDARDS_INDEX.md:62` · `docs/knowledge/_meta/lifecycle.md` · `engineering/verification/reports/2026-08-01-multi-domain-repository-finding.md` · `composer.json` (MIT) · MEMORY "Product positioning (2026-11-16)".
- **Backlog and plans:** EKS-104, EKS-106, EKS-123 · plan `20261129-1700-db-safety-hook-stdin-contract-plan.md`.
- **Plugin sources:** `bootstrap`, `app-harness`, `validate.sh`.
