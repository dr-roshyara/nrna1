# Architecture gap → backlog reconciliation (Session C)

| | |
|---|---|
| **Date** | 2026-11-21 |
| **Commission** | "Session C: Architecture Gap Reconciliation and Actionable Backlog Creation" (the Principal, 2026-11-21) |
| **Inputs** | gap audit `docs/publicdigit/architecture/reviews/2026-11-21-publicdigit-architecture-and-development-gap-audit.md`; post-audit verification (2026-11-21); D-214; the decision record; the register; `docs/publicdigit/backlog/` |
| **Repository at inspection** | branch `election-flow-updated`, HEAD `3f8109f24`; 30 entries in `git status` before this work, none of them this session's code |
| **Principal direction** | **D-266 preserved, unchanged** (2026-11-21). No new decision number. |
| **Authority** | none; it records and proposes. **No story is authorised by it.** |
| **Not done** | no code, test, migration or decision change; no staging; **no commit** (the commission forbids it) |

## 1. Executive summary

- **Every verified gap now has a home:** an existing backlog item, a new story or epic, a register row, or a decision-sheet entry. Nothing exists only in review documents.
- **Nine new backlog items** (PBDIGIT-400 … 408) and **seven new register rows** (ORG-09 … ORG-12, FOR-06, QA-13, QA-14).
- **Seven existing register rows** got a backlog link in a previously empty column (MEM-07, MEM-16, ORG-01, GEO-05, FOR-01, COM-01, QA-09). MEM-16's status also moved from `NOT_ANALYSED` to `NEEDS_BUSINESS_DECISION`.
- **Existing items were reused, not duplicated:**
  - PBDIGIT-349 (I-4), 389 (S3-1d, S3-1e), 398 (guards), 399 (failed COMMIT);
  - 347 (Forum discovery), 351, 359, 360, 386, 387 (operations and migrations), 346 (Geography G-8), 390 (legacy freeze).
- **Critical path under D-266:**
  1. records synchronised (PBDIGIT-400);
  2. P-2, P-3a, ARB-1 without (5);
  3. S3-1d → S3-1e; I-4 in parallel;
  4. P-14, placement, import decisions, ARB-2;
  5. import (401) → S4 (403);
  6. S5 (405);
  7. S6 (406).
- **Parallel:** Geography readiness (407); operational readiness (408).

## 2. Finding-by-finding reconciliation

| Audit finding | Still present? [V 2026-11-21] | Represented by | Notes |
|---|---|---|---|
| AG-1 ward closing across two contexts | yes | **PBDIGIT-404** (new); register **ORG-12** (new); 403 S4-h | deferred unless P-7 = yes |
| AG-2 a future-dated term blocks closing | yes (`Position.php:265-272`) | PBDIGIT-404 | Principal question |
| AG-3 registering an existing unit tree | yes | **PBDIGIT-403 S4-c**; register **ORG-09** (new) | P-14 |
| AG-4 no membership entry route | yes (`AdmitMemberHandler.php:49-62`) | **PBDIGIT-401** (import, MEM-16), **PBDIGIT-402** (application, MEM-07) | decisions listed in each |
| AG-5 Governance answers missing; K-7 plan inconsistency | yes | **PBDIGIT-389** (reused: S3-1d, S3-1e), register GOV-04 … GOV-07 | P-2, P-3b |
| AG-6 no signed-in member link | yes | **PBDIGIT-349** (reused, I-4), register ID-05 | P-3a |
| AG-7 historical belonging query | yes | **PBDIGIT-403 S4-i**; register **ORG-11** (new) | only if P-7 = yes; ARB-4 |
| AG-8 placement answers overstated | yes | PBDIGIT-402 decisions 2 … 3; PBDIGIT-403 S4-e | P-6, Q-207 |
| AG-9 where moderation challenges are recorded | yes | **PBDIGIT-405 S5-f**; register **FOR-06** (new) | ARB X-4 |
| AG-10 failed COMMIT | yes | **PBDIGIT-399** (reused); register **QA-14** (new); 408 O-7 | not authorised |
| AG-11 legacy cycles and reads | yes (baselined) | ratchet baseline; PBDIGIT-390 (freeze); D-144 | **no new item:** frozen, no action |
| Records: D-337 … D-340 uncommitted | yes | **PBDIGIT-400**; register **QA-13** | owner Session A |
| Records: stale status rows | yes | PBDIGIT-400 | — |
| Records: PBDIGIT-355 "DONE" | yes | PBDIGIT-400 | not edited (Session A's file) |
| Records: PBDIGIT-340 status | yes | PBDIGIT-400 | — |
| Records: untracked review files, blueprint | yes | PBDIGIT-400 | — |
| Records: [PA] answers not D-numbers | yes | PBDIGIT-400 | — |
| Contract K-4, T-2, T-4 | missing | PBDIGIT-403 S4-f; register ORG-06 | — |
| Contract unit events | missing | PBDIGIT-403 S4-g; register ORG-10 (new) | ARB-2 |
| Contract C2 consumer and guard | missing | PBDIGIT-398 (reused); 403 S4-a | — |
| Contract admission message | missing | PBDIGIT-402, 403 S4-e | G-1, G-2 |
| Contract Forum ↔ Governance (T-1, K-5, K-7) | missing | PBDIGIT-389; 405 | — |
| Newsletter new context | missing | **PBDIGIT-406** (new); register COM-01 … COM-06 | — |
| Geography P-3 source permissions | open | **PBDIGIT-407 G-P3** (new); register GEO-05 | no backlog item until now |
| Geography data verification | open | PBDIGIT-407 G-P5 (new) | — |
| Monitoring | open | **PBDIGIT-408 O-4** (new); register QA-09 | no backlog item until now |
| Counsel (P-4 questions 1 … 7) | open | PBDIGIT-408 O-6 (new) | — |
| `laravel/socialite` leftover | present (`composer.json:17`) | PBDIGIT-408 O-8 (new) | P3 |
| R5-1 … R5-19 | as the audit's §7 (self-review) | PBDIGIT-404 (R5-1 … 4, 19); 403 (R5-5, 8 … 11, 15); 405 (R5-16); **R5-18 resolved** by `cad0a001c` | the Forum package itself is not edited here |

**Consolidated or not duplicated:**
- the I-4 and S3-1d/e work stays in their existing stories;
- the ward closing parts of R5-1 … R5-4 and R5-19 are one item (404), not five;
- the K-4 / T-2 / T-4 / C2 consumer pieces are stories inside one S4 epic.

**Could not be updated safely (other sessions' files, left untouched):**
- PBDIGIT-355, 389, 395 (backlog);
- register rows ID-04, ID-05, PL-13, MEM-04, MEM-12, ORG-03, GOV-01 … GOV-03;
- `DEVELOPMENT-STATUS.md`;
- the decision record.

**Required changes are listed in PBDIGIT-400.**

## 3. Prioritised execution roadmap (D-266 order; parallel work separate)

| # | Step | Business problem solved | Prior decisions | Authorised? | Can start now? |
|---|---|---|---|---|---|
| 0 | **PBDIGIT-400** records sync | every session sees the true decision state | Principal go to commit | no | **yes, once you say so** (Session A) |
| 1 | S3-1d plan (PBDIGIT-389) | Governance can answer "may act", "is the forum covered", "who may post" | P-2, P-3b, ARB-1 without (5) | no | after the decisions |
| 2 | S3-1e (PBDIGIT-389) | Membership acts get a real authority answer | S3-1d accepted | no | no |
| 3 | membership import (PBDIGIT-401) | existing parties bring their members | the P-1 import decisions, D-160 scope | no | no |
| 4 | S4 (PBDIGIT-403) | units, existing tree, placement, K-4, unit events | P-14, placement, P-6, P-7, P-10, ARB-2 | no | no |
| 5 | admission journey (PBDIGIT-402) | new people join | A-1, B-1, B-2, placement, Q-207 | no | no |
| 6 | S5 Forum (PBDIGIT-405) | the first product milestone | the above; X-4; P-5 | no | no |
| 7 | S6 Newsletter (PBDIGIT-406) | official communication | S5; counsel | no | no |
| ∥ | I-4 (PBDIGIT-349) | "who is signed in, as which member" | P-3a | no | after P-3a |
| ∥ | Geography readiness (PBDIGIT-407) | official data published | O-1, P-3, signature | no | partly (permissions are external) |
| ∥ | Operations (PBDIGIT-408) | production possible | various | no | analysis only |

## 4. Principal decision sheet (unresolved; the answers are not inferred)

| # | Question (plain words) | Consequence | Options | Recommendation (analysis) | Blocks |
|---|---|---|---|---|---|
| 1 | **P-7:** must the first Forum release support closing a ward? | yes: a hard two-department process first | no / yes | **no** | PBDIGIT-403 scope, 404, 405 S5-g |
| 2 | **P-2:** where is the "who may post" rule built? | without it nobody posts | A separate step / B wait for S3-2 / **C inside S3-1d** | **C** | S3-1d plan |
| 3 | **P-3a:** approve the I-4 plan (development and test)? | every member screen needs it | yes / with changes / no | yes | PBDIGIT-349 |
| 4 | **P-3b:** prepare the S3-1d plan once ARB-1 is signed? | the next Governance step | yes / not now | yes | PBDIGIT-389 |
| 5 | **P-14:** who records a joining party's existing wards? | without it, no existing party can be onboarded | registrar from evidence / committee decision per unit | registrar from evidence | PBDIGIT-403 S4-c, 401 |
| 6 | **Placement:** does every admitting body automatically place, or only when granted? When nobody may place, keep the chosen unit or use the top unit? (Q-207) | how new members land in units | as stated | — (no recommendation yet; needs Q-207) | PBDIGIT-402, 403 S4-e |
| 7 | **Import:** attester; duplicates; bad rows; missing end dates; is an import "joining" or "data migration" (D-160)? | whether parties can bring their members | as stated in PBDIGIT-401 | treat it as joining | PBDIGIT-401 |
| 8 | **PBDIGIT-399:** authorise the investigation? | availability after a lost connection; integrity is safe | yes / later | later | none urgent |
| 9 | **Records:** may Session A commit the decision record and fix the status rows (PBDIGIT-400)? | removes the main risk the audit found | yes / no | **yes** | everything after it |

## 5. ARB decision sheet (none accepted; all proposals)

| Item | Question | Contexts | Status |
|---|---|---|---|
| ARB-1 (1)–(4), (6), (7) | forum identity `unit-forum:{unitRef}`; direct-only coverage; T-1 Governance-only | Governance, Deliberation | proposed; **can be signed now** |
| ARB-1 (5) | owner, order, refusal and recovery for closing a unit | Organisation, Governance | proposed; only if P-7 = yes |
| ARB-2 | unit lifecycle events (full state, per-unit sequence, `basisRef` typed and optional) | Organisation → Deliberation, Communication | proposed |
| ARB-4 | historical belonging as a separate query; K-4 unchanged (D-215) | Organisation → Deliberation | proposed; only if P-7 = yes |
| X-4 | where a moderation challenge is recorded | Deliberation, Contestation | open |
| PBDIGIT-398 | per-consumer guard beside A-3 | all | no act needed unless A-3's meaning changes |

## 6. Completion report

- **Files created:**
  - `docs/publicdigit/backlog/PBDIGIT-400-record-synchronisation-decisions-status-backlog.md`
  - `docs/publicdigit/backlog/PBDIGIT-401-membership-attested-register-import.md`
  - `docs/publicdigit/backlog/PBDIGIT-402-membership-admission-journey.md`
  - `docs/publicdigit/backlog/PBDIGIT-403-organisation-s4-epic.md`
  - `docs/publicdigit/backlog/PBDIGIT-404-unit-closing-cross-context-discovery.md`
  - `docs/publicdigit/backlog/PBDIGIT-405-deliberation-forum-s5-epic.md`
  - `docs/publicdigit/backlog/PBDIGIT-406-communication-newsletter-s6-epic.md`
  - `docs/publicdigit/backlog/PBDIGIT-407-reference-geography-production-readiness-epic.md`
  - `docs/publicdigit/backlog/PBDIGIT-408-operational-and-production-readiness-epic.md`
  - this report
- **File modified:** `docs/publicdigit/implementation-roadmap.md`. Only new rows and previously empty backlog cells (plus MEM-16's status). **Other sessions' uncommitted edits in that file are preserved.**
- **Existing IDs reused:** PBDIGIT-346, 347, 349, 351, 359, 360, 386, 387, 389, 390, 398, 399.
- **New local IDs:** PBDIGIT-400 … 408 (next free after 399; none used elsewhere in git history at inspection).
- **Generated view:** `docs/publicdigit/TODO.md` is regenerated by its hook and was not edited by hand.
- **Not changed:** application code, tests, migrations, the decision record, `DEVELOPMENT-STATUS.md`, guides, session files; no production system touched.
- **Review commands:**
  ```bash
  git diff -- docs/publicdigit/implementation-roadmap.md
  git status --short docs/publicdigit/backlog/ docs/publicdigit/architecture/reviews/
  ```
  The new files are untracked; read them directly.

**Stop.** Waiting for the Principal's review and answers. No implementation story is started.
