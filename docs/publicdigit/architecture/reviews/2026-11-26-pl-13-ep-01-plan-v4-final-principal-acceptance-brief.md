# PL-13 EP-01 plan v4: final Principal acceptance brief

| | |
|---|---|
| **Status** | **READ-ONLY CHALLENGE AND DECISION PREPARATION.** Decides nothing, records nothing, modifies no plan |
| **Author** | Session A, the author of v3, v4 and the readiness challenge. **This is not independent assurance**; the independent review stays gate E after implementation |
| **Subject** | `2026-11-26-pl-13-ep-01-implementation-plan-v4-candidate.md` and `…-plan-v3-to-v4-reconciliation-report.md` (both unchanged) |

**Labels:** ACCEPTED DECISION · VERIFIED (CODE) · VERIFIED (TEST) · INFERRED · PROPOSED · UNRESOLVED. **No tests were run.**

**Disagreements with the prompt:** none.
- **Commits:** the prompt forbids them, while the standing instruction asks for one at each step. I follow the prompt.
- **My earlier reports** are treated as claims, not evidence. Where this brief relies on one of them, it re-checks it, or labels it INFERRED.

## 1. Executive verdict
**READY WITH MINOR CORRECTIONS.**
- **No blocking finding.**
- **One material gap:** the repository ports that P1 defines say nothing about write conflicts. So the "recorded once" rule and the "established once" rule would depend on a find-then-write sequence that is not safe once P2 adds a real database (F-1).
- **Four minor corrections:**
  - the published answer types (F-2);
  - how discriminating the tests are (F-3);
  - command behaviour when a store is unavailable (F-4);
  - what happens on an identical retry (F-5).

**All five are corrections to the plan's text, not new domain rules.**

## 2. Acceptance assessment
| Area | Assessment |
|---|---|
| **Domain model** | Two aggregates, justified: after D-374, no rule spans the time-zone history and established existence (ACCEPTED DECISION D-374; INFERRED from v4 §4, and **no hidden coupling found**: neither aggregate references the other, and each query method reads one). Record-once is classified as an EP-01 restriction (v4 §4.2), consistent with U-3. Forward-only change: `effectiveFrom ≥ at`, a non-empty reason, strictly after the last setting, so **equal effective instants are impossible** and the history order is total |
| **Temporal model** | `effectiveFrom` inclusive; the first setting has `effectiveFrom = recordedAt = the captured instant`; a later setting has `effectiveFrom ≥ recordedAt`; selection is the latest `effectiveFrom ≤ t`; before the first setting, `BeforeCalendar` (D-374). Answers for future instants are provisional (C-8). **Consistent**; only test discrimination needs tightening (F-3) |
| **Value objects** | `Instant` (integer µs), `CalendarDate` (`checkdate`, years 1–9999), `ZoneId`, `EvidenceRef` (non-empty); `ActorId` reused from `Shared` (VERIFIED (CODE): an opaque non-empty string). No framework; no Membership type; nothing added to `Shared` |
| **Application** | Order: one clock capture → authority → zone check → find → construct → write. **Denial precedes every repository call** (v4 §5), so a denial cannot mutate anything. The behaviour on a store failure is unstated (F-4) |
| **Published query** | Two independent methods, each reading one aggregate; per-method state table; `Unavailable` per store; no fallback; no snapshot promised; the zone id and evidence are not exposed. **It returns domain types**, unlike the repository's convention (F-2) |
| **Evidence** | References only; nothing retrieved, verified or adjudicated; no computed, period or joining date; D-148's document-existence check deferred (v4 §10). The names `EvidenceRef` and `supportingRefs` do not suggest verification. The guide must repeat the limitation |
| **Guards** | The ratchet's A-1, A-2 and A-3 cover every `app/Contexts/<C>/<Layer>/` file, Organisation included (VERIFIED (CODE): `ArchitectureRatchet::violations`). The one new guard is proportionate, and its limits are stated |
| **Test matrix** | It covers every requirement; some tests would **execute** a path without **proving** it (F-3) |
| **Scope** | Organisation Domain and Application, doubles, tests, guide and evidence only. None of: persistence, migrations, bindings, routes, UI, Governance, Membership, S4, MEM-06, historical answers, correction, document verification, production. **Proportionate** |

## 3. Material findings
| ID | Severity | Source | Class | Description | Impact | Recommendation |
|---|---|---|---|---|---|---|
| **F-1** | **MATERIAL** | v4 §4.3, §5, §11 | INFERRED | Both handlers refuse duplicates by `find` and then write. The port contracts (`save`, `add`) **state no conflict behaviour**. v4 gives P2 compare-and-set only for `OrganisationTimeZone`, and **nothing for `EstablishedExistence`**. Under concurrency (P2), two requests can both pass `find`, so two existence records or two first settings could be written | U-3's restriction and "history never rewritten" would hold only by luck once a real database exists. P1 defines the ports, so this is the moment to fix the contract | Add to v4 §4.3: `add` **refuses atomically when a record exists** (`AlreadyRecorded`); `save` takes the expected version (absent for a new aggregate) and refuses a stale one (`ConcurrentChange`). The P1 doubles implement this. The handler's `find` stays an early, friendly refusal. P2 implements the contracts (a unique key; compare-and-set) |
| **F-2** | MINOR | v4 §6; `tests/Architecture/baselines/published-language.json` | VERIFIED (CODE) | The query returns `CalendarDate` and `Basis` from `Domain/Calendar`. The published types listed for other contexts sit in `Application/Published` (13 of 14 entries; the exception is Membership's `MemberId`) | P3 would have to list Organisation domain types as published language, letting other contexts depend on Organisation's domain | Define the answer types (for example `LocalDateAnswer`, `EstablishedExistenceAnswer` and `CalendarRefusal`) in `Application/Published`, mapped from the domain. The baseline entries come in P3 |
| **F-3** | MINOR | v4 §13 | INFERRED | Several tests would pass for plausible wrong implementations: (a) the timeline at `T2`, if `Z1` and `Z2` give the same date at `T2`; (b) "one clock capture", if the double returns the same value on every call; (c) "no repository access on denial", if only the final state is checked; (d) isolation, if both organisations use the same zone; (e) ordering, if the equal-instant case is not tested | weaker proof than claimed | (a) choose `T2` and the offsets so that the local dates differ (for example `T2` at 23:30 UTC, `Z1` +00, `Z2` +02); (b) a clock double that **increments** on each call, asserting both values equal; (c) **spy repositories** that record calls, asserting none; (d) different zones and dates per organisation; (e) a test that `change` at exactly the last `effectiveFrom` is refused |
| **F-4** | MINOR | v4 §5 | INFERRED | v4 defines `CalendarStoreUnavailable` for the query but not for the commands | unclear refusal semantics | state: a command meeting `CalendarStoreUnavailable` (on find or write) **refuses with `Unavailable`; nothing is written**; one test per command |
| **F-5** | MINOR | v4 §5; `BootstrapFoundingRegistrar.php` (has an `idempotencyKey`) | VERIFIED (CODE) | Governance's commands are idempotent per key; v4's commands have no key, so an identical retry after a lost response is refused as "already established" or "already recorded" | a retried request gets a refusal, not its original result; no data risk | state it explicitly as **EP-01 behaviour (no idempotency key; an identical retry is refused)**. Adding keys is a later choice, not P1 |
| O-1 | OBSERVATION | D-371 | ACCEPTED DECISION | a future existence date passes the shape rules; it refuses every Governance act (fail-safe) | none | no rule added (D-371 requires only a valid date) |
| O-2 | OBSERVATION | v4 §3 | VERIFIED (development host only) | 64-bit integers were checked on the development host, not on production | none for P1 | re-check with P2's environment evidence |
| O-3 | OBSERVATION | v4 §4.1 | INFERRED | "strictly after the last effective-from" means a pending future change cannot be preceded by a later-recorded, earlier future change | conservative; there is no change command in EP-01 | none |

## 4. Principal decisions
| # | Question | Evidence | Recommendation | Consequence | Blocks |
|---|---|---|---|---|---|
| **PD-1** | Do you acknowledge years 1–9999 as a **representation limit** of `CalendarDate`, not a domain rule? | v4 §3 (PROPOSED); `Day` starts at 0001-01-01 (PQ-2); no real organisation predates year 1 or postdates 9999 | **acknowledge** | it becomes a documented technical limit, revisable without a decision | plan acceptance (acknowledgement only) |
| **PD-2** | Authorise recording the approved but unrecorded **U-1, U-2, U-3, PQ-4 and the gate model** (and PQ-1, recommended), with their exact scope; **not** PQ-3 or PQ-5 | v4 §1, §12; the reconciliation report §5 | **authorise** | traceable prerequisites | **the P1 go** (not plan acceptance) |

No other Principal decision is needed. F-1 … F-5 are plan corrections within v4's own design latitude.

## 5. Acceptance conditions
**Plan acceptance:**
1. F-1 … F-5 applied as a recorded revision of v4 (v4.1 or an addendum). A text-only change.
2. PD-1 acknowledged.

**Implementation go:**
1. PD-2 recorded.
2. The go names the worktree and branch, the base commit, the file boundary (v4 §15), the verification (gate B) and one authorised commit.
3. Operational checks **at the go**, all freshly verified:
   - the base commit exists and is appropriate (`9cfd8d857` or a later commit carrying v4 and these reports, if they are committed first);
   - the branch name is unused;
   - the new worktree is clean after creation;
   - `nrna1-identity-i4`, `nrna1-s5-g1` and `.claude/worktrees/*` are untouched;
   - the main tree's uncommitted work from other sessions is not carried over;
   - every changed path is inside v4 §15.

**Deferred:**
- **P2:** atomic `add` and compare-and-set in PostgreSQL (F-1), real zones, the migration, 64-bit confirmation (O-2);
- **P3:** published-language baseline entries (F-2), `Day` (PQ-2), Governance;
- **MEM-06:** PQ-6.

## 6. Recommended next step
**Accept plan v4 after the narrow corrections F-1 … F-5**, with PD-1 acknowledged. Then record PD-2's prerequisites.

**Implementation still requires a separate Principal go.**

**Files:** this brief only. **Nothing else was modified; no code, tests, worktree, branch, stage or commit.**
