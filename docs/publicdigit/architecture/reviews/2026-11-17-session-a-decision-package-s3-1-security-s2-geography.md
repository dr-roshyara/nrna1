# Session A decision package: Governance S3-1 (Q-27, Q-28), PBDIGIT-368, Membership S2 gaps, Geography readiness (2026-11-17)

**By:** Claude (Session A). **Decides nothing.** Verified against the repository at `6500c8a3d` (branch `election-flow-updated`; Session B's uncommitted frontend files untouched).

**Verified since the last report:**
- the committed documents and backlog agree: PBDIGIT-354 *implementation complete, awaiting acceptance*; PBDIGIT-368 *S-1/S-2 fixed, S-3 … S-8 confirmed*; the S3-1 plan PROPOSED;
- **two new facts** affect the decisions (§1.1, §3).

## 1. Q-27: organisation units before Organisation S4

### 1.1 New fact: there is no organisation-unit data anywhere

- **No units table, model or migration exists** in any context. The legacy code expresses structure only through **committees** (`CommitteeModel`: `level`, `parent_committee_id`, `operational_geo…`).
- **Consequence:** the plan's Option A, "an interim adapter over existing Organisation data", **has nothing faithful to read.** Reading legacy committees as units would merge "committee" and "unit", which D-142 keeps apart (a committee *serves* a unit).

### 1.2 Options, in business terms

| Option | What it means for the organisation | Consequences | Risks |
|---|---|---|---|
| **A′ (recommended): root unit only, through a port** | Governance asks a `UnitsAsAt` port, owned by Organisation, which units are active on a date. **Until S4, the interim adapter knows exactly one unit: the organisation's root (top) unit**, existing from the organisation's registration. Committees and offices can be recorded **for the whole organisation** (the Highest Committee, editors and moderators covering everything); **committees for lower units wait for S4.** | Keeps D-266's order. Backed by **D-114**: "an organisation may start with only its root unit". No invented units. | Lower-unit committees are not available before S4 |
| B: build S4's unit registry first | Organisation's units and hierarchy (S4-a) come before Governance S3-1 | Committees for every level from the start | **Reorders D-266**; S3-1 waits |
| C: opaque unit references, unchecked until S4 | Committees name any unit id; nothing checks it exists | Fastest | **Breaks G-I7** (an organ attached only to active units); bad references must be repaired later |
| (rejected) derive units from legacy committees | — | — | merges two concepts against D-142; inherits PBDIGIT-368 S-5 / S-6 data defects |

### 1.3 The boundary under A′ (exact responsibilities)

| Piece | Responsibility | Must never |
|---|---|---|
| **Port `UnitsAsAt`** (Published Language **owned by Organisation**, declared where Governance consumes it) | `activeUnitsAt(organisation, date, knownAt)` → unit references, or **refused** (complete or refused, D-73) | write anything; return a partial answer |
| **Interim adapter** (Organisation infrastructure) | answers **`{root}`** for any date on or after the organisation's registration; refuses earlier dates | invent units; read committees; be called from anything but the port |
| **Governance** | enforces G-I7 (organs attached only to active units on every date of their life) through the port | own, create or store units |

**Retirement rule (proposed):**
- S4 replaces the adapter **in the same commit** that creates Organisation's unit store.
- An architecture test names the adapter, so its removal is visible.
- The root unit's identity is kept stable across the switch.

**Tests (proposed):**
- G-I7: attaching to the root unit is accepted; attaching to an unknown unit is refused;
- a date before registration is refused;
- the port never writes (architecture: no write method; the adapter does not touch Governance tables);
- organisation isolation (another organisation's root is not this one's).

## 2. Q-28: where the new Governance model lives

**Verified:**
- **Convention:** Membership already keeps its new model under `Domain|Application|Infrastructure/Organisational/`, beside frozen legacy code. Its isolation is guarded by `MembershipLedgerIsolationTest` and `MembershipSlice1aBoundaryTest`.
- **No dependency cycle:**
  - Membership consumes AuthorityCheck through **its own** port (D-238) and never imports Governance;
  - Governance consumes `UnitsAsAt` and never imports Membership;
  - Organisation (S4) will consume nothing from Governance's model.

| Option | Meaning | For | Against |
|---|---|---|---|
| **A (recommended)** | `app/Contexts/Governance/{Domain,Application,Infrastructure}/Organisational/` | same convention as Membership; one Governance folder; a guard test (no import of `Governance\Domain\Committee` / `Authority` / `Approval` from `Organisational`, and the reverse) | two models in one folder until the legacy code is retired |
| B | a new top-level folder | physical separation | splits one bounded context across two folders; the folder name says nothing true about the domain |

## 3. PBDIGIT-368: decision matrix

**Route facts (verified):**
- **The committee-member API is reachable through THREE loaded route sets:**
  - `routes/governance-api.php` (twice: `RouteServiceProvider`, and `routes/organisations.php:417`, both `ensure.organisation`);
  - `routes/api_v1.php` (`tenant.api` checks the user belongs to the header's organisation).
- **The debug routes are live in two files:** `governance-api.php` and `api_v1.php`. `routes/api/governance.php` is loaded nowhere (dead).
- **Callers:**
  - `CommitteeMemberManager.vue` calls `test-auth`, `test-membership` and `test-post-debug` (diagnostic calls);
  - `AssignMemberModal.vue` calls the member API;
  - `CommitteeList.vue` and `Committee/Edit.vue` link to the dashboard;
  - the pages are `Committee/Dashboard`, `Committee/Index`.

| # | Business impact | Security impact | Evidence | Recommended action | Alternative | Test (RED first) | Release impact |
|---|---|---|---|---|---|---|---|
| **S-3** | a stranger sees who sits on a party's committees | **any verified account** reads committee members of any organisation | `committeeRoutes.php` group `auth, verified` only → `CommitteeDashboardController::show` | **retire** the legacy committee screens (D-144) | fix: membership guard + read rule (a read rule is a business decision) | an account of organisation B gets 404/403 on A's dashboard | **blocks** production exposure |
| **S-4** | a member makes themselves chair | **any member** adds or removes anyone, **any role** | `Api\Governance\CommitteeMemberController::store/destroy`; three route sets | **retire** the endpoints (Governance S3 replaces them) | fail closed (refuse every call) until S3; **never an owner/admin check** (D-167) | a plain member's `store` is refused; nothing written | **blocks** |
| **S-5** | committee data of one organisation under another's address | cross-tenant read with a slug | `CommitteeModel::getRouteKeyName()='slug'` global; `GetCommitteeDashboard` ignores `$tenantId` | **retire** with S-3 | scoped binding + tenant-filtered lookup | `/organisations/A/committees/{B-slug}/dashboard` → 404 | **blocks** |
| **S-6** | committees show wrong areas | integrity, not access | write `operational_geo`; read `operational_geo_reference` / `geo_unit_id` | **separate data-integrity slice** (or moot if retired) | — | write then read returns the same area | blocks area features; not S2/S3 |
| **S-7** | invitations silently unsent; never expire | reliability | `Mail::to(...)->send` synchronous; no `expired` write | fix before promoting invitations | — | mail failure leaves a retriable state; expiry recorded | not blocking now |
| **S-8** | debugging data in production | **session id returned to JavaScript**; own memberships listed | `test-auth`, `test-membership`, `test-post-debug` in two loaded files | **remove** (smallest slice) + remove the frontend diagnostic calls (Session B) | — | each route answers 404 | **must not reach production** |
| **S-9 (new, low)** | an anonymous API call gets a server error instead of "please sign in" | robustness only (no bypass) | `tenant.api` runs before `auth` and calls `$request->user()->organisations()` on null | fix in the S-8 slice or separately | — | anonymous request with a header → 401, not 500 | not blocking |

**Retirement needs coordination:** the screens are Session B's (frozen legacy, D-144 / D-160). Retiring them removes the "Committees" pages until Governance S3 / Organisation S4 provide replacements.

## 4. Membership S2: remaining acceptance gaps

| # | Gap | State |
|---|---|---|
| 1 | D-177 §12 | **mapped by file, not row by row** (P-O-1); a row-by-row mapping is documentation work, possible before acceptance |
| 2 | MI-15f wording | predates D-270 (two exceptions). **No rule change:** read it as "no fact other than the two"; your acknowledgement suffices |
| 3 | **200-member group bound** | **Evidence:** 500 items held all the organisation's membership writes for 3.9 s; 200 items for 0.98 s (~7.8 ms per item, one record at a time). **Why it matters:** during a group, every other membership write in that organisation waits. **Above the limit:** final `inapplicable(group-too-large)`; the committee splits the resolution, or uses ungrouped renewals (unlimited). **A higher limit is technically practical:** batching the inserts per group would cut the per-item cost; that is an engineering slice with re-measurement. **Not changed without your decision.** |
| 4 | PostgreSQL / concurrency | strong for S2-4, S2-6b, S2-6c (races and mutants); no full mutation run (P-O-4) |
| 5 | Organisation calendar | both date-driven executors unwired until S4 (D-239) |
| 6 | Governance producer | no producer before S3 |
| 7 | PBDIGIT-359 | every S2 migration needs signed approval |
| 8 | consumer properties | `InForceUnrestricted` (D-177 §12 last row) provable only with Forum / Newsletter |

## 5. Geography production-readiness matrix (D-267: design closed)

| Activity | Status | Blocked by |
|---|---|---|
| local development | **allowed** | — |
| automated tests (isolated PostgreSQL) | **allowed, green** | — |
| approved source-data use | **only CLDR 47** (licence-clear, D-87); UN M49 / ISO / Nepal sources not accepted | **P-3** |
| production migration | **not allowed** | **P-2** (PBDIGIT-359 implemented, awaiting your acceptance) |
| publication | **not possible** (the port refuses everyone) | **P-1** (Platform Owner, PBDIGIT-360) |
| production consumption (G-M2 read routes; explorer) | code ready; **nothing published to read** | P-1 … P-3 |
| consumer checkpoint proof (C3) | no consumer yet | **P-4** |
| Organisation integration | later release | **P-5** (D-147) |

## 6. Decisions required from the Principal

1. **Q-27:** A′ (root unit only via the port) / B / C.
2. **Q-28:** A / B.
3. **S3-1 plan:** approve (amended by Q-27 / Q-28) or send back.
4. **PBDIGIT-368:** S-3, S-4, S-5 retire or fix; S-8 remove now (and S-9 with it)?
5. **G1-1:** Membership S2 acceptance, including MI-15f's reading and the 200-member bound.
