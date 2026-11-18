# G1-4: architecture-based migration classification and technical readiness review (2026-11-18)

**For:** the Human Arb Chief. **By:** Claude (Session A).
**Under:** D-288 (G1-4 Option B) and the Principal's scope decision of 2026-11-18 (**Option B: classify by architectural ownership, not file date**).
**Supersedes:** the *classification methodology* of `2026-11-18-g1-4-new-model-migration-readiness-review.md` (date-based). That review stays as historical evidence; the decisions it records are unchanged.
**Follow-up (D-289):**
- Q-C is decided as B: 109 rows form class **L** (live Election product).
- F-1 and F-2 are decided as A: production state first.
- **Environment reconciliation:** `2026-11-18-g1-4-migration-environment-reconciliation.md`.

**Full inventory (all 267 rows, 16 columns):** `2026-11-18-g1-4-architecture-based-migration-readiness-review-appendix-inventory.md`.

> **This report approves nothing and authorises no production migration.** D-288 remains in force:
> - the migration-approval control is accepted;
> - **the production baseline remains unsigned**;
> - no key, signature file, production marking, production migration or deployment is authorised.

---

## 1. Executive summary (business language)

- **What was reviewed:** every one of the **267** migrations in the production baseline.
  - Each one is sorted by **what it belongs to**: the new context-owned model, the older application, shared platform infrastructure, or unknown.
  - Each one gets a readiness finding.
- **The biggest result is not a count; it is two problems in the older part:**
  1. **F-1:** a legacy migration (`2026_04_15_140049_backfill_active_members_fees_status_to_exempt`) **marks every active member with an unpaid fee as "exempt"**. If it has not yet run on a production database, running it would **waive real members' fees**, and it cannot be undone.
  2. **F-2:** a legacy migration (`2026_05_19_215036_fix_election_memberships_unique_index_mysql_compat`) **creates a table literally named `false`** and fixes nothing.

  **Both need your decision** (§12). I changed nothing.
- **The new context-owned model** (Membership ledger, Reference Geography, Identity, Adjudication, Contestation, Election determinations): **41 migrations.**
  - 11 are ready for your review: Membership on the central database.
  - 17 need review.
  - 13 are blocked: Identity I-1 … I-3 by D-244; the organisation-database set by PBDIGIT-351.
- **Platform infrastructure:** 14 migrations. **Older application:** 207. **Owner unknown:** 5.
- **Production state of every migration is NOT VERIFIED.** Session A has no production access. That evidence must come from the production operator (§11).

| Readiness | Count |
|---|---|
| READY FOR PRINCIPAL REVIEW | **12** |
| REVIEW REQUIRED | **200** |
| BLOCKED | **16** |
| UNVERIFIED | **39** |
| **Total** | **267** |

## 2. Scope and method

1. **Manifest integrity check** (§3).
2. **Coverage:** every migration file on the migrator's paths compared with the manifest.
3. **Static extraction over all 267 files**, by a script run in the scratchpad that read the code as data. It records:
   - tables created, altered or dropped in `up()`;
   - column drops and renames;
   - raw SQL, FKs, uniques, CHECKs, triggers, functions and extensions;
   - PostgreSQL-only constructs and driver branching;
   - transaction opt-outs;
   - the shape of `down()` (drops, reverts, refuses, empty), and whether a destructive `down()` is guarded.
4. **Manual reading** of the code of:
   - every class A, D and E migration (60);
   - the 42 November files (headers and bodies);
   - every legacy migration the extraction flagged as rewriting data or behaving oddly (§7).
5. **Evidence lookups:** owning story status, decision record and existing evidence folders.
6. **Tests:** none were run for this report. The test evidence cited is from runs earlier on 2026-11-18, named as such.

**Limits:**
- Class B rows not flagged by the extraction were **not read line by line.** Their technical-review column says "static extraction".
- Their owners are heuristic unless they come from a context folder.

## 3. Repository state and manifest integrity (verified 2026-11-18)

| Check | Result |
|---|---|
| Branch / HEAD | `election-flow-updated` / `cbb2b72e1` (D-288 commit) |
| Staged changes before this work | none |
| Session B's uncommitted files | present, untouched, not staged |
| Manifest entries | **267** (central 254, organisation set 13) |
| Manifest SHA-256 | `a50a49247da2774171b099d64be35d8bd6c2d45b8f83dc56f1e5ff784151b44f`, **unchanged** |
| Per-entry hashes | **all 267 file hashes equal the manifest** |
| Missing files | **0** |
| Signature file | **none** |
| `platform:migrations:check` | `[MA-SIGNATURE] no valid public verification key is deployed (MIGRATION_APPROVAL_PUBLIC_KEY)`: the expected refusal |
| Coverage | **every file on the migrator's registered paths is in the manifest** |

Files **outside** the migrator's paths, which the manifest does not include and `migrate` does not run:
- `app/Contexts/Geography/Infrastructure/Database/Migrations/Tenant/` (3);
- `app/Contexts/Membership/Infrastructure/Database/Migrations/Landlord/` (1);
- `database/migrations_backup_*` (289).

This is not an omission; it is repository clutter (observation only).

**Ordering check (automated):**
- no migration alters a table before the migration that creates it;
- no migration alters a table that no manifest migration creates.

## 4. Classification rules

| Class | Rule (one primary class per entry) | Count |
|---|---|---|
| **A** New-model / context-owned | persistence of an accepted or authorised new bounded context or ledger: `org_membership*`, `refgeo*`, `identity_*`, the Membership organisation set, and the Adjudication / Contestation / Election determination context folders | **41** |
| **B** Legacy | the previous application model. This includes **older migrations inside context folders** (legacy `App\Contexts\Geography`, the pre-ledger Membership committee / role model, legacy Governance projections, frozen by D-144). It also includes the **live Election product's schema** (see Q-C below) | **207** |
| **C** Transitional / compatibility | a migration whose *primary* purpose is to bridge old and new | **0** |
| **D** Shared platform / infrastructure | Platform registry and operations, migration-control records, the organisation-set identity and outbox, messaging infrastructure (outbox, inbox, processed events, dead letters), Laravel framework tables | **14** |
| **E** Unresolved | the owner cannot be established from the evidence | **5** |

**Why C is 0.** The transitional elements found are **secondary parts** of class A migrations:
- `identity_account_persons`, the 1:1 bridge to legacy `users`, in `2026_11_13_100000`;
- the central Membership ledger's FK to the legacy `organisations` table (F-13; the organisation set uses `organisation_identity`).

They are recorded in those rows.

**Reclassified from the date-based review:**

| Migration | Date-based | Now |
|---|---|---|
| `2026_10_09_100000_create_org_membership_tables` | legacy | **A Membership** (prerequisite of every Membership migration) |
| `2026_06_27_000001`, `2026_07_08_000001`, `2026_07_30_000001`, `2026_08_03_000001` (Adjudication) | legacy | **A** |
| `2026_07_09_000001` (Contestation) | legacy | **A** |
| `2026_07_08_000002` (Election applied determinations) | legacy | **A** |
| `2026_05_04_000001_create_outbox_events_table`, `2026_05_10_000002`, `2026_05_20_000001`, `2026_07_06_000001`, `2026_07_10_000001`, `2026_03_05_000014` | legacy | **D** |
| `2026_03_07_000001`, `2026_03_07_add_organisation_isolation…`, `2026_04_11_000001`, `2026_04_11_000002`, `2026_05_28_000000` | legacy | **E** |
| older context-folder migrations (Geography 4, Membership 13, Governance 2) | "context folder" | **B**: folder is not ownership |

## 5. Complete inventory

All 267 rows, with every required column, are in the **appendix**.

**Reconciliation:**
- by class, A 41 + B 207 + C 0 + D 14 + E 5 = **267**;
- by readiness, 12 + 200 + 16 + 39 = **267**.

| Class \ Readiness | READY | REVIEW REQUIRED | BLOCKED | UNVERIFIED |
|---|---|---|---|---|
| A | 11 | 17 | 13 | 0 |
| B | 0 | 173 | 0 | 34 |
| D | 1 | 10 | 3 | 0 |
| E | 0 | 0 | 0 | 5 |

## 6. Detailed technical review: classes A and D (55)

### 6.1 Membership ledger (A, 21)

- **Central (11): READY FOR PRINCIPAL REVIEW.** Its owning stories are accepted: PBDIGIT-260 conditionally, 264, 329, 343, and 354 by D-287.
  - **Schema:** composite keys `(organisation, membership, seq)`; same-member FKs; kind CHECKs added branch by branch; append-only and insert-once triggers; a partial unique index as the one-final-outcome compare-and-swap.
  - **Data:**
    - `2026_11_02_180000` verifies the copied values against the facts **before** dropping them, and aborts on any mismatch;
    - `2026_11_12_130000` backfills clocks idempotently;
    - everything else is additive.
  - **Rollback:**
    - the S2 migrations **refuse** to roll back while rows of their kind exist;
    - **`2026_10_09_100000` and `2026_11_12_130000` drop their tables unguarded.** On a populated database that would destroy the ledger.
    - This is mitigated in production only: rollback, reset, refresh, fresh and wipe are **prohibited on protected databases** (D-253; design T9, §18). **Residual risk:** any production database left unmarked.
  - **DDD:** Membership owns every table; there are no other-context tables. `person_ref` is opaque (no person data), consistent with ADR-T11. The FK to legacy `organisations` is the accepted central variant (F-13).
- **Organisation set (10): BLOCKED.**
  - These are parity copies (`OrganisationMigrationsTest`) that run only through provisioning, never through the central `migrate`.
  - Blocked by PBDIGIT-351 (restore drills, a go-live blocker); no operational organisation database exists (D-235, D-236).

### 6.2 Reference Geography (A, 10): REVIEW REQUIRED

- **Schema:**
  - a one-row sequence used as the publication lock;
  - insert-only publications with gap-free positions **enforced by triggers**;
  - immutable claims with before-images;
  - a trigger that closes published revisions;
  - lifecycle CHECKs on candidates and objections.
- **`2026_11_14_110000` stops** if a finding was both confirmed and closed; that is safe.
- **`2026_11_16_400000` needs the `pg_trgm` extension.**
- **Rollback:** unguarded drops. Mitigated as in §6.1.
- **Why REVIEW REQUIRED:** PBDIGIT-346 is IN PROGRESS (stages accepted, G-4 with conditions), and PBDIGIT-369 is not accepted. Publication itself also needs P-1 and P-3.

### 6.3 Identity (A, 4)

- **`2026_11_13_100000` (G-0): REVIEW REQUIRED.** Its own header gate says "until the Principal approves its rollout".
- **`610000`, `620000`, `630000`: BLOCKED by D-244** (development and test only).
  - `630000` **corrects `620000`'s schema** (three FKs become plain provenance ids, so that retention deletion is possible).
  - `630000`'s `down()` always refuses, so it is irreversible by design.
  - **620000 and 630000 must never be deployed apart.**

### 6.4 Adjudication, Contestation, Election determinations (A, 6): REVIEW REQUIRED

- **Schema:**
  - string ids;
  - `organisation_id` as `string(64)` **without an FK**, so tenant isolation is by application only;
  - uniques per organisation;
  - a PostgreSQL partial unique index (one active process per challenge), as raw SQL with no driver guard;
  - `determinations` uses soft deletes on an aggregate-state row;
  - `challenges.submitted_content` may hold personal data.
- **Traceability:** EPIC-004K / PB-005 / ADR-era references; **no PublicDigit story or production acceptance located.**
- **Not a defect finding:** whether FK-less isolation is the accepted design is a question for the owning decisions, which I did not locate.

### 6.5 Platform and infrastructure (D, 14)

| Group | Finding | Readiness |
|---|---|---|
| `2026_11_16_380000` migration executions (central) | append-only (triggers) | **READY FOR PRINCIPAL REVIEW** |
| organisation-set identity, outbox, executions (3) | provisioning only | **BLOCKED** (PBDIGIT-351) |
| registry, founding application, organisation jobs, technical operations (4) | `310000` **stops on a populated registry** | REVIEW REQUIRED |
| outbox, inbox, processed events, dead letters, outbox provenance, Laravel framework tables (6) | see the next list | REVIEW REQUIRED (production state) |

Findings for the six infrastructure tables:
- **`outbox_events` and `inbox_events` FK `organisations` ON DELETE CASCADE:** hard-deleting an organisation deletes its event audit chain. Organisations are soft-deleted, so this is rare, but it is not prevented.
- `dead_letter_queue` stores payloads with no retention rule.
- `processed_events.committee_id` ties it to the legacy governance projections.

## 7. Legacy findings (B, 207) and limitations

- **34 UNVERIFIED.** These rewrite or seed data, drop or rename columns, use raw SQL, or show no detectable schema effect. Read manually where critical:
  - **F-1 `2026_04_15_140049`:** `UPDATE members SET fees_status='exempt' WHERE fees_status='unpaid' AND status='active'`. **`down()` is empty.** This is irreversible business-data rewriting.
  - **F-2 `2026_05_19_215036`:** `Schema::create('false', …)`, a stub with a wrong table name. According to its header, the real fix is `2026_05_20_085627`.
  - `2026_05_05_000002` backfills **Nepal** geographic levels into every "geographical" organisation through `DB::table`, which bypasses the Organisation model's immutability guard. A non-Nepal organisation would receive Nepal levels.
  - `2026_03_20_205443` converts commission roles into election officers **through the Eloquent model**, so its result depends on the model code at run time.
  - Data seeds or rewrites: role hierarchy / localisations / mappings (insert seed rows), voter-slug expiry, election-membership voted fields, member ended status, income organisation fields, committee slugs.
  - `2026_04_19_000001_convert_all_enums_to_varchar_for_postgresql`: drops and recreates columns.
  - `2026_04_13_000000`: a no-op.
- **173 REVIEW REQUIRED.** Additive per static extraction; production state is the open question. Example of a well-guarded one: `2026_10_12_000001` (PBDIGIT-274) refuses unless the expected constraint exists and no duplicates exist, and runs with a `lock_timeout`.
- **Limits:** no historical backlog trace for most class B rows (`NOT VERIFIED`); owners heuristic.

## 8. Dependency map (class A and D)

```
legacy organisations ──► 2026_10_09_100000 org_membership tables (A)
   └► 2026_11_02_180000 ─► 2026_11_03_120000 ─► 2026_11_12_130000 clocks
        ├► 2026_11_15_340000 renew ─► 350000 suspend/restore ; 340000 ─► 2026_11_16_370000 correct ∞
        ├► 2026_11_15_360000 scheduled resignations
        └► 2026_11_16_390000 receipts ─► 410000 held parts ─► 2026_11_17_420000 groups

refgeo: 2026_11_13_120000 stream ─► 130000 revisions ─► 150000 close ; 120000 ─► 140000 before-images
        130000 ─► 180000 candidates ─► 181000 ; 120000+130000 ─► 190000 objections
        120000 ─► 2026_11_14_100000 notices ─► 110000 resolved-once ; 120000 + pg_trgm ─► 2026_11_16_400000

identity: 2026_11_13_100000 ─► 2026_11_15_610000 ─► 620000 ═► 630000 (corrects 620000; ship together)

platform: 2026_11_13_170000 registry ─► 2026_11_14_310000 founding (stops if registry non-empty)
outbox:   2026_05_04_000001 ─► 2026_07_10_000001 provenance

organisation set (provisioning only, own order):
          300000 identity ─► 300100 ledger ─► 300200 clock trigger ─► 300300 readiness ─► 300400 outbox
          ─► 300500 renew ─► 300600 ─► 300700 ─► 300500 executions ─► 300800 ─► 300900 ─► 301000 ─► 301100
adjudication: 2026_06_27 determinations ─► 2026_07_08_000001 ; 2026_07_30 processes ─► 2026_08_03
```

**Ordering concern (observation, not a defect):** the organisation set has **two files numbered `…_300500`**:
- `2026_11_15_300500` (renew);
- `2026_11_16_300500` (executions).

Their full timestamps differ, so the order is well-defined.

## 9. Data-integrity, rollback and operational risks

| Risk | Where | Severity | Mitigation today |
|---|---|---|---|
| Irreversible waiver of unpaid fees | F-1 | **critical if pending** | none; needs your decision |
| Junk table `false` | F-2 | low (no data) but a defect | none; needs your decision |
| Nepal levels written into non-Nepal organisations | `2026_05_05_000002` | medium if pending | none |
| Unguarded destructive `down()` on ledgers, registry, identity, refgeo | many class A and D | high in an unprotected database | **production rollback prohibited on protected databases** (D-253, T9) |
| CASCADE delete of the outbox / inbox audit chain | outbox, inbox | medium | organisations soft-deleted |
| Refusals on unexpected production data | `2026_11_02_180000`, `2026_11_14_110000`, `2026_11_14_310000`, `2026_10_12_000001` | safe (they stop, change nothing) | by design |
| PostgreSQL-only SQL | all class A, most D | **blocking if any production database is not PostgreSQL** | engine NOT VERIFIED |
| `pg_trgm` extension | `2026_11_16_400000` | operational | administrator prerequisite |
| Personal data without a retention rule | `dead_letter_queue`, `challenges.submitted_content` | legal (U-3 family) | none |

## 10. Production authorisation findings

- **Explicit production acceptance found for any migration: none.**
- **Explicitly prohibited:** Identity I-1 … I-3 (D-244).
- **Explicitly gated by their own files:**
  - every November Membership, Geography and Platform migration ("not before the control" or "development and test only");
  - `2026_11_13_100000` ("until the Principal approves its rollout").

## 11. Production-state evidence gaps (request for the production operator)

**NOT VERIFIED:**
- engine and version;
- applied migrations and batches;
- pending migrations;
- whether deployed files match the manifest;
- organisation databases;
- manual schema changes.

**Minimum evidence needed:**
1. The engine and version of each production database.
2. The central `migrations` table: migration, batch.
3. The same for each operational organisation database, or confirmation that none exists.
4. That list compared with the manifest: applied / pending / unknown.
5. For applied migrations: evidence that the deployed file equals the manifest's version. For example, compare `git log --follow` of each file with the deployment date, or deploy-time hashes.
6. Known manual schema changes or exceptions.
7. **Specifically: whether F-1 (`2026_04_15_140049`) and `2026_05_05_000002` have already run.**

## 12. Decisions requiring the Human Arb Chief

**F-1 (PBDIGIT-386). The fee-waiver migration (`2026_04_15_140049`).** Business problem: if it has not yet run on a production database, the first production `migrate` would mark every active member with an unpaid fee as exempt. That loses real receivables, and it cannot be undone.
- **Options:**
  - (a) obtain production state first: if already applied, it only needs recognition;
  - (b) if pending, neutralise it (make `up()` a no-op) by a deliberate, test-first change before signing;
  - (c) keep it as is and accept the waiver as intended.
- **Recommendation:** (a), then (b) if pending. Signing it unseen would approve the waiver.
- **Blocks:** signing.

**F-2 (PBDIGIT-387). The `false` table migration (`2026_05_19_215036`).**
- **Options:**
  - (a) leave it; production gets an empty table named `false`;
  - (b) correct it to a no-op by a deliberate, test-first change.
- **Recommendation:** (b), unless production evidence shows it already ran (then drop the table by a new forward migration).
- **Blocks:** signing (cosmetic, but it approves a defect).

**Q-C. Is the live Election product's schema "legacy" for the baseline?** It is classified B here (pre-hexagonal, not superseded).
- **Options:**
  - (a) keep it in B;
  - (b) give it its own class "live product".
- **Recommendation:** (b) for clarity. **Non-blocking.**

**Q-S. The first signature's scope** (not prepared further). The design requires every file to be covered, so READY / REVIEW REQUIRED / BLOCKED / UNVERIFIED must each receive your disposition before signing. Options include postponing files by deliberate changes. **Session A does not choose.**

## 13. Readiness disposition summary and criteria

| Disposition | Criteria used | Count |
|---|---|---|
| **READY FOR PRINCIPAL REVIEW** | code read; no known blocking technical issue; owning story accepted by the Principal | 12 |
| **REVIEW REQUIRED** | effects established (read or extracted) but acceptance, production state or a stated question remains | 200 |
| **BLOCKED** | an explicit decision (D-244) or a go-live blocker (PBDIGIT-351) prevents readiness | 16 |
| **UNVERIFIED** | data rewriting or seeding, destructive or raw-SQL effects not fully read, no detectable effect, or owner unknown: **no reliable conclusion yet** | 39 |

A READY row is **not** approved for production.

## 14. Recommended next steps

1. **The single next step: obtain the production-state evidence (§11) from the production operator,** starting with item 7 (F-1). It decides F-1, F-2 and most REVIEW REQUIRED rows.
2. Decide F-1, F-2 and Q-C.
3. Then a manual read of the 34 legacy UNVERIFIED rows that the production evidence shows as **pending**. Applied ones only need recognition.
4. Only then, the signing scope (Q-S).

## 15. Statement

This report **approves nothing**, authorises **no** production migration, and changes **no** migration file or manifest entry. D-288 stands. Only the Human Arb Chief signs (D-251, D-254).

**Traceability:** D-244 · D-251 … D-256 · D-253 · D-287 · D-288 · PBDIGIT-260, 264, 274, 329, 332, 343, 345, 346, 349, 351, 354, 359, 369 · previous review `2026-11-18-g1-4-new-model-migration-readiness-review.md` · brief `2026-11-18-g1-4-migration-baseline-review-brief.md`.
