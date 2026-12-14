# PBDIGIT-408 (epic): operational and production readiness

**Status:** PROPOSED · per story; not authorised (its own status: NEW) *(status line normalised by PDGE, 2026-12-14, on the Principal's instruction "fix the status lines now"; the story's own text below is unchanged)*

**Status:** NEW (created 2026-11-21 by Session C) · `NOT_ANALYSED` / per story · **Context:** Platform, Identity, all contexts · **D-266 phase:** independent; **gate to Milestone 2** (`DEVELOPMENT-STATUS.md` §E) · **Not authorised.**

## Business problem
Everything accepted so far is accepted for **development and test only**. Production needs controls that are tracked in many places or not at all. This epic lists them in one place. **It is kept separate from the business-context stories.**

## Stories

| Story | Outcome | Existing item | State |
|---|---|---|---|
| O-1 migration baseline signed | production migrations unlocked by the Principal's signature | PBDIGIT-359, 386, 387 | `NEEDS_BUSINESS_DECISION` |
| O-2 Owner bootstrap | the first Owner established with evidence | PBDIGIT-360 | `NEEDS_BUSINESS_DECISION` |
| O-3 restore drills | backups proven restorable | PBDIGIT-351 | `PLANNED_NOT_AUTHORISED` |
| **O-4 monitoring** | stuck scheduled executions, clock anomalies and relay lag are visible | **none until now** (register QA-09) | `NOT_ANALYSED` |
| O-5 Identity production conditions | I-3 production conditions C-1 … C-3 met; D-244 (4) decision | PBDIGIT-349 | `NEEDS_BUSINESS_DECISION` |
| O-6 privacy and legal review | counsel's answers to P-4 questions 1 … 7 (special-category data, visibility, retention, import basis, unlawful content, erasure, archived-forum readers) | none (new; P-4) | `NEEDS_BUSINESS_DECISION` |
| O-7 failed-COMMIT availability | after a failed COMMIT the next command works or fails clearly | **PBDIGIT-399** | `PLANNED_NOT_AUTHORISED` |
| O-8 dependency hygiene | the unused `laravel/socialite` dependency is removed after sign-in removal | none (new) | `NOT_ANALYSED` (P3) |

## Priority
Not on the development critical path. **Required before any production use.**

## Traceability
Audit §6 (Migration, Operations); D-244, D-288, D-327; register PL-02, PL-06, PL-07, QA-09, QA-14.
