# S-5 Step 4: attestation reads and pre-checks, tactical plan (APPROVED Rev 2.3, D-473)

**Story:** PBDIGIT-433 · **Authority:** D-470 (Rev 1, plan only) and D-472 (Rev 2 and Rev 2.1, plan only); Rev 2.2 and Rev 2.3 prepared on the Principal's instructions of 2026-12-02 (plan only); **Rev 2.3 approved and gates G1–G7 decided by D-473 (2026-12-02). Slice 4.1 only is authorised** · **Parent plan:** `docs/plans/20261130-1430-s5-thin-organisation-import-coordinator-tactical-design-plan.md` (Rev 2.1, D-457) §6.1 steps 1–5 and the pre-check table, §6.2, §6.6, §8, §10, §13 step 4 · **Branch:** `organisation/s5-thin-import-coordinator` (`../nrna1-s5`, HEAD `404eb2dcd`, clean).

## Revision history
- **Rev 1** (`3ee68853a`): the first candidate.
- **Independent review:** `docs/publicdigit/architecture/reviews/2026-12-02-pbdigit433-s5-step4-plan-independent-review.md` (`dc9495722`): **ACCEPT WITH CONDITIONS**, 1 MAJOR, no BLOCKER.
- **Rev 2** (`dd23a7223`): every finding S4P-1 … S4P-18 is addressed; G2 is split into G2a/G2b. The Principal authorised the revision (plan only, under D-470; recorded in D-472).
- **Second independent review:** `docs/publicdigit/architecture/reviews/2026-12-02-pbdigit433-s5-step4-plan-rev2-independent-review.md` (`824f6a3e8`): **ACCEPT WITH CONDITIONS**; **S4R-1 MAJOR**: the Rev 2 "all-or-nothing" CHECK evaluates to NULL for all six partial-NULL combinations, and PostgreSQL accepts a NULL CHECK.
- **Rev 2.1** (`0b7a8871f`; D-472, plan only): answers S4R-1 … S4R-13. Changes are confined to §C (notes), §D, §F, §G, §H (deviation → gate G7) and §J.
- **Third (targeted) independent review** of Rev 2.1 (2026-12-02; delivered as text to the Principal, **not saved**): **ACCEPT WITH CONDITIONS**, no BLOCKER or MAJOR; findings **R21-1 … R21-6** (MINOR) and five observations. Its PostgreSQL regex claims rest on the documentation; the reviewer could not run PostgreSQL.
- **Rev 2.2** (this; plan only, on the Principal's instruction of 2026-12-02): answers R21-1 … R21-6, the five observations and the Principal's package-id decision. Changes are confined to the header, §C, §D, §F, §G, §H, §J and the approval line. **The never-NULL CHECK, the exact UPDATE comparison, legacy recovery, the `RunInputs` extension, the S5S3F-6 fix, the read order and early stop, fail-closed mapping, exception propagation, "no running run in Step 4", the same-lock Step 4/5 handover and the G6 fixture are unchanged.**
- **Fourth (verification) review** of Rev 2.2 (2026-12-02; delivered as text to the Principal, **not saved**): **ACCEPT WITH CONDITIONS**, no BLOCKER or MAJOR; findings **M1 … M4** (MINOR) and observations. It ran no PostgreSQL; its trigger-ordering and ARE-escape statements rest on the documentation.
- **Rev 2.3** (this; plan only, on the Principal's instruction of 2026-12-02): answers M1 … M4, three accepted observations and records the Principal's reading of D-460 (c). Changes are confined to the header, the revision history, §A, §B, §C, §F, §G, §H, §J and the approval line. **The accepted design is unchanged:** the never-NULL CHECK, the exact UPDATE comparison, legacy recovery, `RunInputs` as the single PHP home of the rule, package-id ownership by `RegisterPackage`, the C-1 → GB-4 → calendar order with early stop, fail-closed handling and exception propagation, no running run on pass, the same-lock Step 4/5 handover, the Step 4/5 boundary, the G6 fixture (revisited at Step 5) and the risk tier (no new path; not reclassified).

| Fourth-review item | Where Rev 2.3 answers it |
|---|---|
| **M1** the revision table said "19 `open(…)` call sites" | R21-3 row below corrected: **21 test call sites (17 + 4)**, plus `FakeImportRunStore::open`, plus the production signature and caller edits; §G "Step 3 regression" item 3 lists them |
| **M2** a fabricated enum case cannot be written (PHP enums are closed) | §G: the two fake-case tests replaced by **exhaustiveness tests over `cases()`** for `CalendarRefusal` (3), `RegisterAttestationOutcome` (3) and `PackageAttestationsOutcome` (4), each pinning its count; §C: the `default` arm kept as a fail-closed safeguard, **unreachable by construction** for the current enums; §F rows reworded |
| **M3** how the [CHECK] tests write their values | §G "How the database tests write their values": bound parameters (or `chr(11)`), **never `E'…'`**; one transaction per case with `SET LOCAL session_replication_role = replica`; SQLSTATE **23514** + constraint **`org_import_runs_inputs`**; accepted rows `refused` with a reason or on distinct packages (the unique-running index still applies); FK not exercised under `replica`; `tamper()` not used for these |
| **M4** slice 4.5's G7 dependency only implicit | §H: 4.5 depends on **4.1–4.4, G7** |
| Obs. trigger/constraint ordering | §H: a new stop condition; §J risks: documented reasoning kept apart from verified behaviour |
| Obs. `/D` anchor | §G: `"pkg\n"` added to the malformed package ids |
| Obs. ActorId wording | §C: the command receives an already-constructed `ActorId`; an invalid one is refused where its caller constructs it |
| **Principal: D-460 (c)** "with C-1's types" | §C: the types of the **published C-1 contract** (`TenantId` + plain strings); no Governance id type in Organisation; checked against D-460 and the C-1 class |
| Principal: business positioning | §A: S-5's place in the minimum capability path stated; §B: Step 3 includes the lock, the run lifecycle and the holdings; §C: retryability derived, never stored |

| Third-review item | Where Rev 2.2 answers it |
|---|---|
| **R21-1** PCRE `\v` is vertical *whitespace*; invalid UTF-8 not refused; "the same class" wrong | §C: PHP rule `'/[^ \t\n\x0B\f\r]/u'` + NUL; one home `RunInputs::isRunInputValue()`; "equivalent set, two regex dialects"; §D: SQL unchanged, nowdoc, **never an E-string** |
| **R21-2** trigger-path tests do not pin SQLSTATE | §G: every trigger-path INSERT/UPDATE asserts **P0001 + message**; NULL → three valid values added |
| **R21-3** the Step 3 raw INSERT will break | §D: INSERT branch checks state **before** inputs; §G "Step 3 regression": raw INSERT gains three columns, codes/messages unchanged; `FakeImportRunStore` signature; **21 test call sites (17 + 4)**, plus `FakeImportRunStore::open`, plus the production signature and caller edits in `Ports/ImportRunStore` (:20), `ImportRunLifecycle` (signature :57, inner call :64), `RoutedImportRunStore` (signature :27, delegation :29) and `PostgresImportRunStore` (:40) (*Rev 2.2 said "19"; corrected in Rev 2.3, M1*) |
| **R21-4** §H list inaccurate; no slice depends on G7 | §H: list corrected against parent §10 line by line; edited accepted files listed separately; G7 in every slice's dependencies |
| **R21-5** character coverage | §G: the character matrix (six whitespace characters, five escape letters, U+2003, `"\xFF"`, `\0`), each labelled PHP / SQL CHECK / trigger |
| **R21-6** the migration guard reads more than "FROM <word>" | §D: the full keyword list, including SQL comments and RAISE text |
| Obs. `IsoDate::parse` → null | §C: fails closed as `package-integrity` |
| Obs. `CalendarRefusal` | §C: matched exhaustively; default → `AttestationAnswerUnexpected` |
| Obs. D-472 | header |
| Obs. bound NUL in the database not verified | §C: PHP refusal mandatory; unchanged |
| Obs. / **Principal decision:** package-id rule | §C: the command checks `^[A-Za-z0-9._-]{1,64}$` through the existing Domain rule (`RegisterPackage`) before the lock; malformed ≠ `package-unknown` (G5) |

| Second-review finding | Where Rev 2.1 answers it |
|---|---|
| **S4R-1 (MAJOR)** the CHECK yields NULL for partial inputs | §D: the never-NULL predicate (the reviewer's §D, verbatim); §G: all six partial-NULL cases at CHECK level and through the trigger; a planted fault |
| S4R-2 PHP `trim` versus SQL `[:space:]`; NUL | §C, §D: ONE ASCII whitespace class `[^ \t\n\v\f\r]` in SQL and PHP; `\0` refused; §G: `"\f"`, `"\u{2003}"`, interior `\0` |
| S4R-3 the legacy-row simulation overstated | §G: reworded; legacy-shape assertions |
| S4R-4 coalesce treats NULL and `''` alike | §D: the exact UPDATE comparison; §G: UPDATE cases |
| S4R-5 a rejected refused-run write; `RunInputs` self-validation | §D: `RunInputs` validates with the database's rule; §F: new row |
| S4R-6 the S4P-8 fix untested; an inconsistent handler case | §G: command-level no-lock tests; the handler case via a fake adapter throw |
| S4R-7 reference-date parsing; pre-check `today` is not the recording date | §C |
| S4R-8 an unknown Governance outcome case | §C: exhaustive mapping → `AttestationAnswerUnexpected`; §G test |
| S4R-9 S5S3F-6 cannot be told apart behaviourally | §D: declared GREEN at once, verified by the diff |
| S4R-10 the §10 deviation not gated | §H, §J: new gate **G7** |
| S4R-11 the fixture's Governance doubles not named | §G, §J G6 |
| S4R-12 run inputs not readable through the port | §D: the limitation is documented for Step 5 and the report |
| S4R-13 Governance "reads" write their boundary | §C note; guide 11 |

| Finding | Where Rev 2 answers it |
|---|---|
| **S4P-1 (MAJOR)** the `NOT VALID` CHECK would block stale-run recovery | §D migration redesigned (all-or-nothing CHECK, INSERT rule in the trigger); §G legacy-row test |
| S4P-2 inputs mutable on UPDATE | §D: the trigger's identity rule covers the three columns |
| S4P-3 wrong fixture claim | §G: fixture approach stated; gate G6 |
| S4P-4 G1 already decided | §J G1 = confirmation of D-457 Q-S5-13 (i); +7 entries, ceilings 219/286 unchanged |
| S4P-5 Step 4/5 handover | §C "Handover to Step 5" |
| S4P-6 eager reads mask refusals | §C: sequential reads with early stop |
| S4P-7 unlisted reasons; GB-4 `Conflicting` | §C: fail closed; explicit mapping |
| S4P-8 citation validated after the lock | §C: validated in the command, before the lock |
| S4P-9 incomplete path list | the risk-tier line below lists the full set |
| S4P-10 deviation from parent §10's list | §H: disclosed |
| S4P-11 `AttestedPart` placement | Domain |
| S4P-12 missing tests | §G: the review's tests 1–10 and two faults added |
| S4P-13 run-record read side | §D: unchanged; tests read the table directly |
| S4P-14 S5S3F-6 | §D, G2b: carried; disclosed one-line fix proposed |
| S4P-15 vague retry wording | §F reworded |
| S4P-16 PHP `trim` versus SQL `btrim` | §D: exact predicate; whitespace tests |
| S4P-17 fixture day ordinals | §G: ordinals derived with `GovernanceDays::dayOf` |
| S4P-18 one gate, two questions | §J: G2a and G2b |

Engineering briefing: 572e6a304e05483ea45cf75c0d709bcc (refused: MISSING_PACKAGE; scope: --package docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md --path app/Contexts/Organisation/Application/Import/ExecuteAttestedImportHandler.php --task "S-5 Step 4: attestation reads and pre-checks")

**EKS contribution record (copied unedited, EKS-117):**
> - **Contribution:** refusal `572e6a304e05483ea45cf75c0d709bcc` at repository commit `6b241cec88af2534a357158480e25821f8559f31`
> - **Delivery status:** refusal, reason `MISSING_PACKAGE`: nothing was supplied
> - **Scope:** 1 candidate context(s) named
> - **Sources:** package files `docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md`
>
> This records what EKS prepared and printed. It is not evidence that it was read, understood, followed, implemented or effective.

**No EKS input received.** One L1 hook reminder (report the refusal; invent nothing) was honoured. Every rule cites the parent plan, a decision or the code; open points are gates (§J).

**Risk tier: R2** (`npm run engineering-path:classify`, 2026-12-02, on the full path set, S4P-9; **reclassified for Rev 2.2** with `Domain/Import/RegisterPackage.php` added: still R2, every path at the tier listed below).
- **R2:**
  - new: `Domain/Import/{AttestedPart, PreCheckRefusal}.php`; `Application/Import/{ImportPreChecks, ExecuteAttestedImport, ExecuteAttestedImportHandler, PreCheckResult}.php`; `Application/Import/Ports/{AttestationReads, CitedPartAnswer, PackageAttestationsList, AttestationAnswerUnexpected, RunInputs}.php`;
  - edited: `Application/Import/{Ports/ImportRunStore, ImportRunLifecycle}.php`; **`Domain/Import/RegisterPackage.php`** (Rev 2.2: exposes its existing package-id predicate, §C);
  - `tests/Architecture/baselines/published-language.json` (an architecture fitness function file).
- **R1:**
  - new: `Infrastructure/Import/GovernanceAttestationReads.php`; migration `Infrastructure/Database/OrganisationMigrations/2026_12_02_500500_add_run_inputs_to_organisation_import_runs.php`;
  - edited: `Infrastructure/Import/{PostgresImportRunStore, RoutedImportRunStore}.php`, `Infrastructure/OrganisationServiceProvider.php`.

## A. Scope and authority
**Objective:** a run of an attested package passes or is refused by the plan's pre-checks, under the session lock, before anything is executed. **No execution** (Step 5).

**Business positioning (Rev 2.3, the Principal's direction; not to be overstated):**
- S-5 serves **Import the Register**, step 4 of the minimum capability path towards Newsletter R1. S-5's internal Step 1–5 numbering is not that path's numbering.
- Step 4 checks package integrity, the cited evidence, package-wide attestation agreement and date eligibility **before** execution. **A passed pre-check is not a Governance authority decision:** "Found is not authority"; C-2 belongs to Step 5.
- S-5's completion target is the **synthetic pilot**: an attested package passes or is refused with a recorded reason, and a passing package executes through S-3/S-4, proven end to end against real PostgreSQL. **S-5 has no production entry point** (parent plan) and **production migration stays locked** (D-288).
- Establishing In-Force Membership and designating the Newsletter editor are **separate, separately gated steps** of the path; the Forum is not part of the Newsletter R1 target. Step 5 needs its own EP-01 plan, independent review and Principal approval after Step 4 is accepted.

| # | In scope | Source |
|---|---|---|
| 1 | Take the (O, P) run lock **before** the pre-checks | §6.1 table; §6.2 Guard |
| 2 | Mark stale `running` runs `interrupted` right after the lock (already in `underLock`) | §6.2; S5V-7 |
| 3 | Re-read P and V; recompute fp(P) and fp(V) (`ImportStore::find`); mismatch → `refused (package-integrity)` | §6.1 step 2 |
| 4 | **C-1** for the cited part: `Found` and equal on the six fields | §6.1 step 3 |
| 5 | **GB-4** for P: contains the cited part; every attestation agrees on the six fields (Q-S5-10 (a)) | §6.1 step 4 |
| 6 | **Dates:** `today(O)` read once; reference date > today; today < effective or decision date | §6.1 step 5; Q-S5-12 (a); S5V-4 |
| 7 | The complete pre-check outcome table with reasons and retryability | §6.1 |
| 8 | Record a **refused** run with its reason | §6.2 |
| 9 | **Importer and cited part on the run** | D-460 (c); §6.1 step 1 (S5P-14, S5V-3) |

**Excluded:**
- execution, S-3/S-4 calls, intents, row re-validation, the report (Step 5);
- held-row resolution; retries or schedulers;
- entry points; production migration;
- Governance writes, or Governance persistence in production code;
- Membership or Identity access;
- the Step 3 observations (except the disclosed S5S3F-6 line, G2b);
- merge and push.

## B. Current-state verification (2026-12-02)
- **Worktree and branch:** `../nrna1-s5` on `organisation/s5-thin-import-coordinator`, HEAD `404eb2dcd`, clean. The foreign commit `e97f3612d` (EKS-119 hook propagation) is recorded, not S-5.
- **Steps 1–2** established the package model and its fingerprints. **Step 3 (accepted, D-469)** is more than package storage: the session lock, the run lifecycle and the organisation-number holdings (3.4, `NumberHoldings`) as well as the store. What Step 4 uses: `ImportStore::find` (recompute and fail closed); `ImportRunLifecycle::underLock/open/end` with the `protect` proof; `ImportRunStore::open(O, P, RunState, ?reason)`; `org_import_runs` (`500400`, no input columns); the trigger `org_import_run_rules()` (an INSERT branch, and an UPDATE identity rule on organisation_id, run_id, package, started_at); `FailureClassifier`.
- **Governance published reads** (read in the worktree):
  - **C-1** `RegisterAttestationLookup::find(O, resolutionRef, partRef)` → `Found` | `NotFound` | `Unknown(reason)`. The reason is a `KnowledgeState` value or `basis-not-established`. Found carries the six fields plus `decisionDay` and `effectiveDay` (Governance ordinals). A malformed citation throws `\InvalidArgumentException`.
  - **GB-4** `RegisterPackageAttestations::list(O, package)` → `None` | `Consistent` | `Conflicting` (**package-fingerprint differences only**) | `Unknown(reason)`, plus a list of `PackageAttestation`.
  - **Both** refuse to run inside an open transaction and require the routed organisation.
- **Calendar:** `OrganisationCalendarQuery::today(O): LocalDateAnswer` (a date, or refused `NotEstablished` / `BeforeCalendar` / `Unavailable`).
- **Days:** `GovernanceDays::dateOf / dayOf` (published language since D-439).
- **Ratchet:** `tests/Architecture/baselines/published-language.json` does not yet list the C-1 or GB-4 types (gate G1).
- **Governance fixtures (corrected, S4P-3):**
  - `GovernancePostgresTestCase::seedAttestation` (lines 150–160) builds a Governance **Domain** `Resolution::record(...)` and commits it through Governance's **Infrastructure** store; only the organ goes through a command (`EstablishOrganHandler`).
  - Its hierarchy (`GovernancePostgresTestCase extends MembershipPostgresTestCase`) differs from `ImportPostgresTestCase extends OrganisationCalendarPostgresTestCase extends MembershipPostgresTestCase`.

## C. Domain and application design
- **Domain `Import/AttestedPart`** (S4P-11): a final value with the citation (resolutionRef, partRef), the six fields, and `decisionDate` / `effectiveDate` as Organisation `CalendarDate`s. The dates come from C-1 (or GB-4 items), converted in Infrastructure.
- **Domain `Import/PreCheckRefusal`** (enum, strings pinned), with `retryable()`:

  | Reason | Retryable |
  |---|---|
  | `package-integrity` | no |
  | `attestation-mismatch` | no |
  | `attestation-unavailable` | yes |
  | `attestation-unreadable` | no |
  | `conflicting-attestations` | no |
  | `calendar-unavailable` | yes |
  | `no-organisation-today` | no |
  | `reference-date-in-future` | yes |
  | `attestation-not-yet-in-effect` | yes |

  `run-in-progress` and `package-unknown` are results only, never recorded. "Retryable" means a new run may succeed later; there is no automatic retry. **Only the reason is persisted; retryability is derived from it (`retryable()`) when the result is returned, never stored.**
- **Port `AttestationReads`** (Organisation language):
  - `part(O, resolutionRef, partRef): CitedPartAnswer`: `found(AttestedPart)` | `notFound` | `unknown(reason)`;
  - `ofPackage(O, package): PackageAttestationsList`: `read(outcome None|Consistent|Conflicting, list<AttestedPart>)` | `unknown(reason)`.

  The adapter passes **only the listed reasons** (`boundary-not-closed`, `basis-not-established`). **Any other reason → `AttestationAnswerUnexpected` (fail closed: thrown, nothing recorded; S4P-7).**

  **Outcomes are mapped exhaustively (S4R-8):** C-1 `Found` / `NotFound` / `Unknown` and GB-4 `None` / `Consistent` / `Conflicting` / `Unknown` are matched explicitly, and the `default` arm throws `AttestationAnswerUnexpected`. A new Governance case therefore never surfaces as PHP's `\UnhandledMatchError`.

  **The `default` arm is unreachable by construction (M2):** both outcomes (and `CalendarRefusal`, below) are closed PHP enums whose every current case is matched, and no fourth case can be fabricated in a test. The arm stays as a **fail-closed safeguard** for a case added later; that future addition is caught by the `cases()` exhaustiveness tests of §G, which turn RED until the new case's mapping is reviewed. No test claims to exercise the arm itself.
- **One run-input rule, one intended character set, two regex dialects (S4R-2; corrected by R21-1):**
  - **The rule:** a run input (importer, resolutionRef, partRef) must contain at least one character outside the six ASCII whitespace characters {space 0x20, tab 0x09, line feed 0x0A, vertical tab 0x0B, form feed 0x0C, carriage return 0x0D}, must be valid UTF-8, and must contain **no `\0`**.
  - **PHP:** `preg_match('/[^ \t\n\x0B\f\r]/u', $v) === 1 && !str_contains($v, "\0")`.
    - **`\x0B`, not `\v`:** in PCRE, `\v` is the generic *vertical whitespace* type (0x0A–0x0D, 0x85, and U+2028/U+2029 under `/u`), not the vertical-tab character. Rev 2.1's PHP pattern therefore differed from SQL (it refused a lone byte 0x85).
    - **`/u`:** `preg_match` returns `false` on invalid UTF-8, so `=== 1` refuses it. PostgreSQL could not store such a value (22021); without `/u`, an importer such as `"\xFF"` would pass PHP and then make the refused-run write fail as `ImportStoreUnavailable` (the S4R-5 failure class).
    - **NUL** is refused explicitly: the database's behaviour for a bound interior NUL is not verified, so the PHP check is mandatory.
  - **SQL:** `~ '[^ \t\n\v\f\r]'` (§D), where PostgreSQL's ARE escapes `\t \n \v \f \r` denote tab, line feed, **vertical tab**, form feed, carriage return. The two patterns therefore denote **equivalent intended sets in two different regex dialects**; Rev 2.1's "the same class" was wrong and is withdrawn. Parity is **not yet empirically verified for PostgreSQL** (the reviewer could not connect); it is proved by the §G character matrix in the first authorised RED/GREEN cycle.
  - **Accepted, not trimmed:** U+2003 (and any non-ASCII space, including U+0085/U+2028/U+2029 under `/u`) counts as a non-whitespace character on both sides. **No trim, no Unicode normalisation** is added anywhere; ActorId's own `empty(trim())` rule adds strictness for the importer only (e.g. `"0"`).
  - **One home (R21-4, Principal direction):** `RunInputs::isRunInputValue(string $value): bool`, a `public static` method on `Application/Import/Ports/RunInputs`. `RunInputs`'s constructor and the command both call it; the rule is written nowhere else in PHP. Dependency check: the command (`Application/Import`) already depends on `Application/Import/Ports` (as `ImportRunLifecycle` does), and `RunInputs` depends only on `Shared\Domain\ValueObjects\ActorId`, which Organisation already uses (Calendar). No new dependency direction.
- **Package id (Principal decision, 2026-12-02; G5 preserved):**
  - the command checks the package id against Organisation's **existing** package-id rule `^[A-Za-z0-9._-]{1,64}$`, **before the lock**. That rule already excludes whitespace, NUL and non-ASCII, so the run-input rule is not applied to the package;
  - **its home is the Domain:** `RegisterPackage` already owns it (`private const ID`, `RegisterPackage.php:16`, applied at submission). Rev 2.2 exposes it as `RegisterPackage::isPackageId(string $value): bool` (`public static`, using the same constant; no change to the pattern or to `RegisterPackage`'s behaviour). The command calls it; no new pattern is written;
  - **existing copies are not consolidated:** the same pattern also appears in `ImportIdentifiers` (Application; package and row ids), `ValidationSnapshot` (snapshot id) and migration 500300's CHECKs. All are identical; consolidating them is outside Step 4 (observation, not implemented);
  - **the distinction:** a **malformed** id is a malformed command → `\InvalidArgumentException`, **no lock, nothing marked**; a **well-formed** id that was never submitted takes the normal lock path → `package-unknown`, **unrecorded** (G5 unchanged).
- **The command `ExecuteAttestedImport(O, package, resolutionRef, partRef, importer ActorId)` validates before any lock (S4P-8):**
  - `package`: `RegisterPackage::isPackageId` → otherwise `\InvalidArgumentException`;
  - `resolutionRef`, `partRef` and the importer's value: `RunInputs::isRunInputValue` → otherwise `\InvalidArgumentException`;
  - **the importer arrives as an already-constructed `ActorId`** (the command does not construct it). An invalid `ActorId` (its own `empty(trim())` rule) is refused with `\DomainException` **where its caller constructs it**, before the command exists; the command then applies the run-input rule to the importer's value as to the other inputs (corrected wording, Rev 2.3);
  - **nothing is acquired and nothing is marked** when validation fails (tested, S4R-6);
  - Governance still validates its own id rules when it reads; Organisation does not import Governance's id types.
- **D-460 (c), "with C-1's types" — the Principal's reading (2026-12-02), checked against the record:**
  - **The wording** (D-460, design answer (c), decision register §11.257): "the importer and the cited part are added to the run in Step 4, with C-1's types."
  - **The reading:** the types exposed by the **published C-1 contract**, which is `RegisterAttestationLookup::find(TenantId $organisation, string $resolutionRef, string $partRef)` (`Governance/Application/Organisational/RegisterAttestationLookup.php`). The citation is therefore held and stored as two plain strings. Governance's `ResolutionId` / `PartId` are built **inside** `find` and are not part of the contract; Organisation does not import them, and Governance's published interface is not changed.
  - **The importer is not a C-1 argument.** It keeps Organisation's own representation: the opaque `ActorId` of parent §6.1 step 1 (D-387), carried by `RunInputs` and stored as text.
  - **Consistent with the record:** no other decision in the register uses "C-1's types", and D-460 states no Governance id type. **No new decision is created**; this clarification is recorded here and with the gate decisions.
- **`RunInputs` (Ports) validates itself with `isRunInputValue`** (S4R-5), because `ImportRunLifecycle::open` is an entry point separate from the command.
- **Dates and their sources (S4R-7):**
  - the **reference date** is parsed from the **stored P** (`IsoDate::parse`, Domain, Step 2) in Application, with no Governance conversion. **`IsoDate::parse` returns `?CalendarDate`; a null fails closed as refused `package-integrity`** (recorded), never as an implicit comparison or a pass. It is unreachable after the fingerprint recompute and submission validation, and is tested with a fake store;
  - the **decision and effective dates** come from C-1, converted from Governance day ordinals in Infrastructure only;
  - **`today` is read once, for the date checks only.** It is **not** Step 5's recording date: Q-S5-6 (d) requires `today()` captured at each intent's creation.
- **Governance "reads" write their knowledge boundary (S4R-13):** C-1 and GB-4 close Governance's boundary (their only write) on the routed, lock-holding connection, outside any transaction. Organisation itself writes nothing to Governance. Guide 11 will say so.
- **`ImportPreChecks`** (pure, no I/O): three stage functions in the plan's order. Each returns pass or the first refusal:
  1. **C-1:**
     - `unknown(boundary-not-closed)` → `attestation-unavailable`;
     - `unknown(basis-not-established)` → `attestation-unreadable`;
     - `notFound`, or `found` with any of the six fields unequal to the stored P/V → `attestation-mismatch`.
  2. **GB-4:**
     - `unknown` → as above;
     - **outcome `Conflicting` → `conflicting-attestations` directly** (S4P-7);
     - the cited (resolutionRef, partRef) absent from the list (including `None`) → `conflicting-attestations`;
     - any listed attestation differing from the cited part on any of the six fields → `conflicting-attestations` (Q-S5-10 (a));
     - identical duplicates pass (Q-G2).
  3. **Dates:**
     - today refused `Unavailable` → `calendar-unavailable`; `NotEstablished` or `BeforeCalendar` → `no-organisation-today`. **`CalendarRefusal` is matched exhaustively** (its three cases, `CalendarRefusal.php:19–21`); the `default` arm throws `AttestationAnswerUnexpected` (fail closed, nothing recorded), never `\UnhandledMatchError`; it is unreachable by construction today (see above);
     - referenceDate > today → `reference-date-in-future`;
     - today < effectiveDate, or today < decisionDate → `attestation-not-yet-in-effect`;
     - equality passes.
- **`ExecuteAttestedImportHandler` (Step 4 part), sequential with early stop (S4P-6):**
  1. `underLock(O, P, body)`. Not acquired → `run-in-progress`. `underLock` marks stale runs.
  2. `find(O, P)`:
     - null → `package-unknown` (nothing recorded);
     - `ImportStoreIntegrityFailure` **from `find` only** → refuse `package-integrity` (S4P-12 test 7: a run-store integrity failure is NOT turned into this).
  3. Read C-1 → C-1 stage; a refusal stops here.
  4. Read GB-4 → GB-4 stage; a refusal stops here.
  5. Read `today(O)` **once** → dates stage.
  6. Refused at any stage → `lifecycle->open(lease, Refused, reason, RunInputs)` (inside `protect`).
  7. Passed → result `pre-checks-passed(frozen attested values, today)`; no run is opened.
  8. **Exceptions propagate:** nothing recorded beyond the stale marking; the lock is released by `underLock`'s `finally`.
- **No Governance read runs inside a protected transaction.** The reads run in `underLock`'s body on the routed, lock-holding session, outside any transaction. Only the run write is in `protect`.
- **Handover to Step 5 (S4P-5; review §10 G3):**
  1. `pre-checks-passed` is an **interim, non-published** Step 4 result. Step 5 continues **inside the same `underLock` body**: no second acquire, no second pre-check.
  2. Step 5's first write is `open(Running, inputs)` through `protect`, which **re-proves lock ownership**. A lock lost between the reads and that write gives `ImportLockLost`, and nothing executes.
  3. Until Step 5 lands, **a passed pre-check leaves no run history.** §6.8's "each run's state and pre-check result" holds from Step 5 on; acceptable, since there is no entry point.
  4. **The `today` inside `pre-checks-passed` serves the date checks only** (S4R-7). Step 5 captures its own `today()` per intent (Q-S5-6 (d)).

## D. Data and persistence
**Migration `2026_12_02_500500_add_run_inputs_to_organisation_import_runs`** (G2a; S4P-1, S4P-2, S4P-16). Forward-only; down() refuses.
- **Columns:** `ADD COLUMN importer text NULL, resolution_ref text NULL, part_ref text NULL`.
- **A fully VALID, never-NULL CHECK `org_import_runs_inputs`** (no `NOT VALID`; S4R-1; the predicate is taken verbatim from the second review §D):
  ```sql
  CONSTRAINT org_import_runs_inputs CHECK (
    (importer IS NULL AND resolution_ref IS NULL AND part_ref IS NULL)
    OR (importer IS NOT NULL AND resolution_ref IS NOT NULL AND part_ref IS NOT NULL
        AND importer ~ '[^ \t\n\v\f\r]' AND resolution_ref ~ '[^ \t\n\v\f\r]' AND part_ref ~ '[^ \t\n\v\f\r]'))
  ```
  - **Why it is never NULL:** a regex term is NULL only when its column is NULL. In that case the same column's `IS NOT NULL` term is FALSE, so the second disjunct is FALSE, and the first disjunct is never NULL. The CHECK is therefore always TRUE or FALSE, and **every partial-NULL combination evaluates to FALSE and is rejected**.
  - **Rev 2's error, recorded:** Rev 2's predicate (`… OR (importer ~ '[^[:space:]]' AND …)`) evaluated to NULL for all six partial-NULL combinations. PostgreSQL accepts a NULL CHECK, so Rev 2's claim "the CHECK holds the all-or-nothing rule" was false.
  - **The ASCII class** `[^ \t\n\v\f\r]` replaces the locale-dependent `[:space:]`. It denotes the same six characters as PHP's `[^ \t\n\x0B\f\r]` in a different regex dialect (§C; R21-1): in PostgreSQL's ARE, `\v` is vertical tab. An interior `\0` cannot be held by PostgreSQL text; PHP refuses it first.
  - **The literal, exactly (R21-1):** the SQL stays a **standard-conforming string** (`standard_conforming_strings = on`, the default; nothing in the repository changes it), so the backslashes reach the regex engine intact. It is embedded in a **PHP nowdoc `<<<'SQL'`** (as 500400 does), so PHP converts nothing and the source holds no invisible control characters.
    - **Never an E-string:** PostgreSQL `E'…'` has no `\v` escape; in `E'[^ \t\n\v\f\r]'` the `\v` becomes the letter `v`, which would silently refuse `"v"` and accept vertical tab. The §G escape-letter tests catch this.
    - **Never a PHP heredoc or double-quoted string** for this SQL.
  - **Wording rule (R21-6):** `OrganisationMigrationSetTest::referencedTables` (lines 64–65) reads any word after `UPDATE`, `JOIN`, `REFERENCES`, `TRUNCATE`, `INSERT INTO`, `DELETE FROM`, `FROM`, `CREATE TABLE`, `ALTER TABLE` or `DROP TABLE` (case-insensitive) as a table reference, and a word before `FOR EACH` / `USING` / `(` after `ON`. It strips **PHP** comments only (lines 47–54), so **SQL `--` comments and RAISE message text are read too**. Every new comment and message in 500500 avoids those keywords followed by a word (e.g. "a run's inputs never change", not "update the inputs"); the guard and its ignore list are **not** changed to make a message pass. `ALTER TABLE org_import_runs` is a genuine reference to a table of the set.
- **`org_import_run_rules()` replaced by `CREATE OR REPLACE`** (the CHECK and the trigger are complements, not alternatives):
  - **INSERT branch:** additionally requires all three inputs non-NULL, raising P0001 with its own message (proposed: `org_import_runs: a new run names its importer and cited part`). **Order (R21-3):** the existing state check (`opens only as running or refused`) runs **first**, then the input requirement, so the existing state-check message and its test are preserved. The CHECK alone allows all-NULL, and all-NULL is legal only for legacy rows (S4P-1);
  - **UPDATE branch:** the identity rule also covers `importer`, `resolution_ref` and `part_ref`, inside the existing `identity never changes` condition (same P0001 message). It uses the **exact** comparison `(NEW.x IS NULL) <> (OLD.x IS NULL) OR NEW.x <> OLD.x` for each of the three, **not `coalesce`**, so a legacy NULL can never be changed to `''`, `' '` or a value, and a value never to NULL (S4P-2, S4R-4). The wording follows the R21-6 rule;
  - every other rule (identity of organisation/run/package/started_at, transitions, delete/truncate refusal, message wording) is unchanged.
- **Consequence:** a pre-500500 `running` row (inputs all NULL) satisfies the CHECK (all-NULL) and the UPDATE rule (the inputs unchanged), so `interruptStale` still moves it to `interrupted`. A new row needs all three inputs (trigger, INSERT); partial or blank inputs are refused by the CHECK even if the trigger is bypassed.
- **Port change (G2b; S4P-13):**
  - `ImportRunStore::open(O, P, RunState, ?reason, RunInputs)` and `ImportRunLifecycle::open(lease, RunState, ?reason, RunInputs)`;
  - `RunInputs` = (`ActorId` importer, resolutionRef, partRef), **validating itself with `RunInputs::isRunInputValue`** (§C; S4R-5), and the single PHP home of that rule;
  - no change to `protect`, `underLock`, `end`, `interruptStale` or the lock class.
  - **`ImportRunRecord` / `runs()` stay unchanged** (no second contract change); tests read the table directly.
  - **Documented limitation (S4R-12):** a run's importer and citation are **not readable through the port**. Step 5 and the report (§6.8) must not assume them; any later read need is a further, disclosed contract change.
- **S5S3F-6 (S4P-14, S4R-9):** `PostgresImportRunStore::open` reads its `INSERT … RETURNING` through `selectOne` with the default read connection. Since 4.3 rewrites that exact statement, it passes `useReadPdo: false` (one argument, disclosed). It is **declared GREEN at once**: `open` runs only inside `protect`, where Laravel already uses the write connection, so no harness test can tell the two apart. It is verified by the diff. `open` remains callable only inside `protect`.
- **Routing, transactions and lock order are unchanged:** session lock → reads (no transaction) → one `protect` write.

## E. Flows
1. **Pass:** validate the command → lock → stale marking → find (fp OK) → C-1 pass → GB-4 pass → today → dates pass → `pre-checks-passed` (no row) → release.
2. **Refused at stage k:** … → stage k refuses → later stages are **not read** → `protect(open(Refused, reason, inputs))` → release → `refused(reason, retryable)`.
3. **Integrity:** `find` → `ImportStoreIntegrityFailure` → refused `package-integrity`, recorded.
4. **C-1:** `notFound` or unequal → `attestation-mismatch`; `unknown` → by reason; an unlisted reason → `AttestationAnswerUnexpected` propagates; a malformed citation → refused at the command, before the lock.
5. **GB-4:** `Conflicting`, absent part, or any differing field → `conflicting-attestations`.
6. **Dates:** as §C.
7. **Concurrent:** the second caller → `run-in-progress`, nothing recorded.
8. **Stale:** a crashed `running` run → `interrupted` (Step 3.3), **including a pre-500500 row with NULL inputs**.

## F. Failure matrix (S4P-15: "propagates" means the caller receives the exception; the classifier only labels it)
| Failure | Detected at | Persisted | Outcome |
|---|---|---|---|
| malformed command (incl. a package id not matching `^[A-Za-z0-9._-]{1,64}$`, invalid UTF-8, `\0`) | command | nothing | `\InvalidArgumentException` / ActorId's `\DomainException` (before the lock; nothing acquired or marked) |
| lock held | `acquire` | nothing | `run-in-progress` (retryable) |
| package unknown (well-formed id, never submitted) | `find` → null (after the lock) | nothing | `package-unknown` (G5) |
| stored reference date unparseable (`IsoDate::parse` → null) | handler | refused run | `package-integrity` (fail closed) |
| a `CalendarRefusal` case added later (unreachable today: the enum is closed and fully matched) | stage (`default` arm) | nothing | `AttestationAnswerUnexpected` propagates (Fatal); the addition itself turns the §G `cases()` test RED first |
| P/V integrity | `find` → `ImportStoreIntegrityFailure` | refused run | `package-integrity` |
| store unavailable | `find` → `ImportStoreUnavailable` | nothing | propagates (classifier: by SQLSTATE) |
| C-1 / GB-4 / dates as §C | stage | refused run | `refused(reason)`, per `retryable()` |
| unlisted Governance reason | adapter | nothing | `AttestationAnswerUnexpected` propagates (Fatal) |
| `NotTheRoutedOrganisation` (C-1, GB-4, today) | read | nothing | propagates (Fatal) |
| day out of range (`dateOf` / `CalendarDate`) | adapter | nothing | propagates (Fatal) |
| lock lost before the refused-run write | `protect` | nothing | `ImportLockLost` propagates (LockLost) |
| **the refused-run write is rejected by the database** (S4R-5): 23514/P0001 → `ImportStoreUnavailable`; 23505 → `ImportStoreIntegrityFailure` | `protect` → run store | nothing (rolled back) | the exception propagates; **the decided refusal is not recorded**. It cannot arise from valid inputs: the command and `RunInputs` enforce the database's rule first |
| a Governance outcome case added later (unreachable today, as above) | adapter (`default` arm) | nothing | `AttestationAnswerUnexpected` propagates (Fatal; S4R-8); the §G `cases()` tests turn RED first |

## G. Test-first plan (RED first; GREEN-at-once cases declared, never faked)
- **Unit, Domain:** `PreCheckRefusal` strings and `retryable()` pinned; `AttestedPart`.
- **Unit, `ImportPreChecks`:**
  - each row of the pre-check table; each of the six fields, in C-1 and in GB-4 items;
  - GB-4 `Conflicting` → `conflicting-attestations` even if the comparison would pass (S4P-12 test 4);
  - identical duplicates pass (test 5);
  - date boundaries (equality passes).
- **Unit, the handler with fakes:**
  - **order across groups** (test 8): integrity versus C-1 unknown → `package-integrity`; C-1 and GB-4 both failing → the C-1 reason; calendar refused while dates would also fail → the calendar reason; reference date in the future and effective date in the future → `reference-date-in-future`;
  - **early stop:** a refusal at C-1 means GB-4 and today are never read;
  - **`today()` called exactly once** (test 9);
  - **each exception by name** (test 6): `ImportStoreUnavailable`; `NotTheRoutedOrganisation` from C-1, GB-4 and today; **Governance's own `\InvalidArgumentException` thrown by a fake adapter** (S4R-6: the command already refuses a blank citation, so this case is Governance refusing an id that passed Organisation's rule); an out-of-range day. Each propagates, with no run row and the lock released;
  - **unlisted `Unknown` reason** from C-1 and from GB-4 → fail closed (test 3);
  - **a refused-run write rejected by the run store** (a fake throwing `ImportStoreUnavailable` / `ImportStoreIntegrityFailure` from `open`) → propagates, nothing recorded (S4R-5).
  - **`IsoDate::parse` null:** a fake store returning a stored P whose reference date is unparseable → refused `package-integrity`, one refused run, C-1 never read;
- **Enum exhaustiveness (M2; replaces Rev 2.2's two "fake case" tests, which PHP's closed enums make impossible to write).** One test per enum, at the layer that maps it:

  | Enum (layer) | Every case → expected mapping | Pinned count |
  |---|---|---|
  | `CalendarRefusal` (`ImportPreChecks` date stage, unit) | `Unavailable` → `calendar-unavailable`; `NotEstablished`, `BeforeCalendar` → `no-organisation-today` | **3** |
  | `RegisterAttestationOutcome` (`GovernanceAttestationReads`, C-1 mapping) | `Found` → `found(AttestedPart)`; `NotFound` → `notFound`; `Unknown` → `unknown(reason)` | **3** |
  | `PackageAttestationsOutcome` (`GovernanceAttestationReads`, GB-4 mapping) | `None`, `Consistent`, `Conflicting` → `read(outcome, …)` with the same outcome; `Unknown` → `unknown(reason)` | **4** |

  - Each test **iterates `Enum::cases()`**, looks every case up in the test's expected-mapping table, exercises the production mapping for it and asserts the result. It **asserts `count(Enum::cases())`** equal to the pinned count and that the table has an entry for every case.
  - A case added to any of these enums therefore turns the test **RED** until its mapping is reviewed and the table and count are updated deliberately.
  - The outcome-mapping cases are exercised through the adapter's mapping on answers built with the published answer factories where they exist, otherwise on the harness against real Governance (slice 4.1 decides which, and the evidence states it).
  - **The `default` arm is not claimed as tested** (§C: unreachable by construction).
  - **integrity catch scope:** a run-store `ImportStoreIntegrityFailure` is not turned into `package-integrity` (test 7);
  - **lock lost before the refused-run write** → `ImportLockLost`, nothing recorded (test 2);
  - refused → one refused run with its inputs; passed → no run; reads outside `protect`.
- **The character matrix (R21-5, R21-1).** Each value is tested **alone**, at each layer marked. **[PHP]** = `RunInputs::isRunInputValue`, `RunInputs`'s constructor and the command (unit); **[CHECK]** = the CHECK with the trigger bypassed (written as described under "How the database tests write their values" below, not through `tamper()`; expected **23514 `org_import_runs_inputs`** or accepted); all three inputs carry the value in [CHECK] rows unless stated:

  | Value | [PHP] | [CHECK] |
  |---|---|---|
  | `' '` (0x20), `"\t"`, `"\n"`, `"\x0B"` (VT), `"\f"`, `"\r"`, each alone | refused | 23514 |
  | `''` | refused | 23514 |
  | mixed whitespace only (e.g. `" \t\r\n"`) | refused | 23514 |
  | the letters `"v"`, `"t"`, `"n"`, `"f"`, `"r"`, each alone | **accepted** | **accepted** (catches an E-string or an escape misread) |
  | valid text with whitespace (e.g. `" a b "`) | accepted | accepted |
  | `"\u{2003}"` (U+2003) alone | accepted | accepted |
  | `"\u{0085}"` (U+0085, UTF-8 `C2 85`) alone | accepted | accepted (under `/u`, pins `\x0B` rather than PCRE `\v`) |
  | `"\xFF"` (invalid UTF-8) | **refused** (`/u`) | not stored (PostgreSQL rejects invalid UTF-8; not a [CHECK] case) |
  | interior `"a\0b"` | refused | not sent (PHP refuses first; the database's bound-NUL behaviour is not asserted) |

  - **Command level** (S4R-6): each refused [PHP] value, as resolutionRef, partRef and importer, → `\InvalidArgumentException` (or ActorId's `\DomainException`), and **the lock port's `acquire` is never called and nothing is marked**.
  - **Package id (Principal decision):** malformed ids (`''`, `'a b'`, `'pkg/1'`, 65 characters, `"pkg\0"`, `"pkgé"`, **`"pkg\n"`** (pins the pattern's `/D` end anchor: without `/D`, `$` would accept a trailing newline)) → `\InvalidArgumentException`, **`acquire` never called**; a well-formed, never-submitted id (`'pkg-never'`) → the lock **is** acquired and released, result `package-unknown`, **no run row** (PostgreSQL), and `RegisterPackage::isPackageId` agrees with `RegisterPackage`'s submission refusal on the same values.
  - The [CHECK] column is **not yet empirically verified**; it is first proved in the authorised RED/GREEN cycle of slice 4.3.
- **How the database tests write their values (M3).** `ImportPostgresTestCase::tamper()` (lines 60–68) runs statements **without bindings** and asserts no SQLSTATE, so it is **not** used for the [CHECK] matrix or the partial-NULL cases. Instead:
  - **A test-only helper in the Step 4 test base** (under `tests/`, not in the accepted `ImportPostgresTestCase`) runs **one transaction per case**: `SET LOCAL session_replication_role = replica`, then **one INSERT with bound parameters**, then rolls back. For a refused case it applies the house assertion `assertRefusedByDatabase($db, $sql, $bindings, '23514', 'org_import_runs_inputs')` (`OrganisationCalendarPostgresTestCase.php:138–152`), which pins the exact SQLSTATE and the constraint name in the message. For an accepted case it asserts the INSERT succeeded and the row reads back byte-identical.
  - **Values travel as bound parameters**, never inside the SQL text. PHP builds them with escapes (`"\x0B"`, `"\u{0085}"`), so no SQL string syntax is involved. Where a value must appear in SQL, it is built with **`chr(11)`** (or `U&'\000B'`); **never `E'\v'`** (in an E-string `\v` is the letter `v`) and no statement is ever written as an E-string.
  - **Every other rule of the row is satisfied**, so only `org_import_runs_inputs` can refuse. A row that should be accepted is `state = 'refused'` with a valid `reason` and `ended_at` set (satisfying `org_import_runs_reason` and `org_import_runs_ended`), or uses a **distinct package** per case: `replica` switches off triggers, but **the `org_import_runs_one_running` unique index still applies**.
  - **`replica` also switches off foreign-key checks** (they are triggers). A successful insert under `replica` is **no evidence about `org_import_runs_package_fk`**; the rows still name a real, submitted package so they stay realistic, and FK behaviour is asserted only by the Step 3 test on the normal path.
  - **The trigger-path tests do not use `replica`.** They go through the normal path with bound parameters and assert **`P0001` and the trigger's message** with the same house assertion. CHECK-level and trigger-path cases stay in separate tests.
- **PostgreSQL, adapter:** `GovernanceAttestationReads` on the harness against real Governance C-1 and GB-4:
  - Found, NotFound, the six fields mapped;
  - **day round trip** (test 10) with 1969-12-31, 1970-01-01, 2000-02-29, 2026-11-30 and the ordinal-range ends;
  - **future-effective fixtures derive their ordinals with `GovernanceDays::dayOf`** (S4P-17; never literal ordinals such as 40);
  - two consistent and two inconsistent attestations; routing isolation; "not inside a transaction".
- **PostgreSQL, migration** (test 1; S4P-1, S4P-2, S4R-1, S4R-3, S4R-4):
  - **Legacy recovery:** a `running` row **that bypasses the 500500 INSERT rule** (the superuser tamper helper, `session_replication_role = replica`, which switches the whole trigger off) is created. **Its legacy shape is asserted** (`state = 'running'`, `reason IS NULL`, `ended_at IS NULL`, all three inputs NULL). It is then `interruptStale`d successfully and ends `interrupted` with NULL inputs.
    - **Honest scope (S4R-3):** this exercises the post-migration UPDATE path (the CHECK, the new UPDATE rule, `interruptStale`), which is what matters. It does not replay "an INSERT under the 500400 rules", or 500500's scan of a populated table; for all-NULL rows those are deterministic.
  - **CHECK level, trigger bypassed** (the per-case helper of M3 above, bound parameters; S4R-1): all six partial-NULL combinations (N,V,V / V,N,V / V,V,N / N,N,V / N,V,N / V,N,N) are **refused with SQLSTATE 23514 `org_import_runs_inputs`**; so is NULL mixed with blank (e.g. N,`''`,V and N,N,`''`). All-NULL and all-valid pass. The per-character cases are the matrix above.
    - **These cases are RED against a Rev 2-style predicate** (a planted fault, below) and GREEN against the never-NULL predicate.
  - **Through the trigger** (the normal path; R21-2): **every case asserts SQLSTATE `P0001` and the trigger's message**, never only "refused", because the CHECK would refuse many of the same rows with 23514 and mask a broken trigger:
    - **INSERT:** all-NULL inputs (the CHECK accepts this row, so only the trigger refuses it) and each of the six partial-NULL combinations → **P0001 "names its importer and cited part"** (the trigger fires before the CHECK); a state other than running/refused **without** inputs → **P0001 "opens only as running or refused"** (state checked first).
    - **UPDATE** (on a run created with valid inputs, and on a legacy all-NULL run created through the tamper helper):

      | OLD → NEW | Expected |
      |---|---|
      | NULL → NULL (all three; e.g. `interruptStale`) | accepted (unchanged) |
      | NULL → `''` (one column) | **P0001** "identity never changes" |
      | NULL → `' '` (one column) | **P0001** |
      | NULL → one valid value | **P0001** |
      | **NULL → three valid values** (the CHECK accepts the result) | **P0001**: the only case that catches "inputs mutable on UPDATE" without SQLSTATE pinning |
      | value → NULL | **P0001** |
      | value → another value | **P0001** |
      | value → the same value (e.g. `end`) | accepted (unchanged) |

  - **CHECK-level cases stay separate** from trigger cases, so each layer is proved on its own.
- **PostgreSQL, end to end:** submit → attest (fixture, G6) → execute, for a pass and each refusal reasonable to stage; tamper → `package-integrity`; concurrent → `run-in-progress`; stale → `interrupted`; the refused row's inputs read from the table.
- **Fixture approach (S4P-3, gate G6):**
  - a test-only helper in the Import test namespace that seeds attestations **exactly as `GovernancePostgresTestCase::seedAttestation` does** (a Governance Domain `Resolution::record` committed through Governance's Infrastructure store; the organ through `EstablishOrganHandler`);
  - it is used by a Step 4 test base extending `ImportPostgresTestCase`;
  - **it needs the same Governance test doubles** `GovernancePostgresTestCase` uses for `EstablishOrganHandler` (`StubRecordingAuthority`, `InMemoryUnitsAsAt`; S4R-11), named and used only in tests;
  - **every seeded attestation is confirmed through the real C-1** (the adapter tests read it back) so the helper cannot drift silently from what Governance publishes;
  - disclosed as test-side use of Governance persistence, **confined to `tests/`** and a deviation from parent §8's "record through Governance's commands". Production code uses only the published reads.
  - **Decided again at Step 5:** C-2 (S-4's authority check) depends on how the competence evaluation was produced, so the fixture choice is revisited there.
- **Architecture:**
  - ratchet green with exactly +7 published-language entries, ceilings 219/286 unchanged;
  - no Governance Domain or Infrastructure import in `app/Contexts/Organisation`;
  - no S-5 caller outside Organisation.
- **Planted faults:**
  - parent §8: skip the fp recompute; accept a V of another P; ignore a GB-4 conflict;
  - a C-1 field unchecked; a GB-4 non-fingerprint difference ignored; the cited part's absence ignored;
  - a date comparison off by one; the conversion swapping effective and decision;
  - a Governance read inside `protect`; a refused run without inputs;
  - **eager reads** (GB-4 read before the C-1 decision);
  - **the INSERT input requirement omitted;** **the inputs mutable on UPDATE;**
  - **the CHECK yields NULL for partial inputs** (the Rev 2 predicate restored; S4R-1);
  - **`coalesce` in the UPDATE rule** (NULL → `''` allowed; S4R-4);
  - **the command validated after the lock** (S4R-6);
  - **PHP and SQL whitespace rules diverging** (e.g. PHP `trim`, caught by `"\f"`; S4R-2);
  - **PHP `\v` instead of `\x0B`** (caught by U+0085 accepted) and **`/u` omitted** (caught by `"\xFF"` refused) (R21-1);
  - **the SQL as an E-string** (caught by the letter `"v"` accepted and VT refused) (R21-1, R21-5);
  - **the trigger's INSERT input rule omitted** (caught by all-NULL INSERT → P0001) and **the input columns left out of the UPDATE identity rule** (caught by NULL → three valid values → P0001) (R21-2);
  - **the package-id check skipped in the command** (caught by `acquire` never called for `'pkg/1'`).
- **Step 3 regression (R21-3; the Step 3 tests are edited only as follows, each hunk shown in the evidence):**
  1. `PostgresImportRunLockTest::test_the_database_keeps_run_history_append_only_and_allows_only_the_planned_transitions` (lines 638–653): the raw `$insert` gains `importer, resolution_ref, part_ref` and each parameter list gains three valid values. **Every expected SQLSTATE and message is unchanged** (P0001 "opens only as running or refused", 23503 `org_import_runs_package_fk`, 23505 `org_import_runs_one_running`, 23514 `org_import_runs_reason`, and the UPDATE/DELETE/TRUNCATE assertions). Without the inputs, lines 643–646 would raise the new P0001 (a BEFORE trigger fires before the FK, unique and CHECK constraints) and line 644 would throw. Line 642 would be unaffected because state is checked first.
  2. `ImportRunLifecycleTest.php:203` `FakeImportRunStore::open` adopts `RunInputs`.
  3. The **21 test call sites** of `open(…)` gain a `RunInputs` argument; their assertions are unchanged: `PostgresImportRunLockTest` **17** (10 direct `ImportRunStore::open` at lines 212, 238, 252, 278, 329, 472, 495, 519, 540, 565; 7 `ImportRunLifecycle::open` at 360, 380, 396, 400, 420, 423, 438–439) and `ImportRunLifecycleTest` **4** (112, 123, 136, 150). These two files are the only tests using the run port (verified by search, 2026-12-02; line numbers re-confirmed by the fourth review). The matching **production** edits (G2b, slice 4.3): `Ports/ImportRunStore.php:20`, `ImportRunLifecycle.php:57` and its inner call `:64`, `RoutedImportRunStore.php:27` and its delegation `:29`, `PostgresImportRunStore.php:40`.
  4. **No other Step 3 behaviour or assertion changes.** This expected breakage is planned; it is not a "new regression" stop.
- **Regression:**
  - Organisation unit; Import and Organisation PostgreSQL; Architecture (0 failures; 08006 classified);
  - one full default suite, with the failure names **quoted in the evidence** (S5S35-4).

## H. Slices
Each slice: tests first → GREEN → faults → evidence → commit.

| Slice | Objective | Files | Depends | Acceptance |
|---|---|---|---|---|
| 4.1 | G1 baseline (+7); `AttestedPart`; the `AttestationReads` port; `GovernanceAttestationReads` with the day conversion; binding | Domain/Import/AttestedPart; Ports/{AttestationReads, CitedPartAnswer, PackageAttestationsList, AttestationAnswerUnexpected}; Infrastructure/Import/GovernanceAttestationReads; OrganisationServiceProvider; published-language.json; tests and the G6 fixture helper | **G1, G6, G7** | adapter PostgreSQL tests against real Governance; ratchet green |
| 4.2 | `PreCheckRefusal` and `ImportPreChecks` (pure), incl. the exhaustive `CalendarRefusal` mapping | Domain/Import/PreCheckRefusal; Application/Import/ImportPreChecks; unit tests | 4.1, **G7** | every table row, edge and order pinned; faults caught |
| 4.3 | run inputs: migration 500500; `RunInputs` (with `isRunInputValue`); `open(…, RunInputs)`; (S5S3F-6 argument); the Step 3 test edits of §G | migration; Ports/{RunInputs, ImportRunStore}; ImportRunLifecycle; PostgresImportRunStore; RoutedImportRunStore; tests | **G2a, G2b, G7** | the legacy-row test; the character matrix ([PHP] and [CHECK]); trigger tests pinned to P0001; Step 3 assertions unchanged except the §G "Step 3 regression" edits |
| 4.4 | `ExecuteAttestedImport(+Handler)` and `PreCheckResult` (the Step 4 part); `RegisterPackage::isPackageId` exposed | Application/Import/{ExecuteAttestedImport, ExecuteAttestedImportHandler, PreCheckResult}; Domain/Import/RegisterPackage; tests | 4.1–4.3, **G3–G5, G7** | flows §E; command-level no-lock tests; package-id malformed vs unknown; unit and PostgreSQL end to end |
| 4.5 | Step 4 close-out | evidence, guide 11, records | 4.1–4.4, **G7** | regression by name; independent review |

**No slice begins before every gate in its "Depends" column is decided by the Principal** (R21-4); every slice names G7 explicitly (M4), and the gates of its predecessors apply to it as well.

**Deviation from parent §10's file list (S4P-10; corrected line by line against §10, R21-4).**
- **New files not named in §10** (the genuine deviations):
  - Domain: `AttestedPart`, `PreCheckRefusal` (arguably within §10's "value objects"; disclosed anyway);
  - Application: `ImportPreChecks`, `PreCheckResult`;
  - Ports: `CitedPartAnswer`, `PackageAttestationsList`, `AttestationAnswerUnexpected`, `RunInputs` (the single PHP home of the run-input rule);
  - migration `2026_12_02_500500_add_run_inputs_to_organisation_import_runs.php` (§10 lists only 500300).
- **Not deviations, removed from Rev 2.1's list:** `ExecuteAttestedImport(+Handler)` (named in §10's Application row) and the test helper (under `tests/Feature/Contexts/Organisation/Import/`, listed in §10 as R0).
- **Edits to accepted files, not new deviations:** the Step 3 files `Ports/ImportRunStore`, `ImportRunLifecycle`, `PostgresImportRunStore`, `RoutedImportRunStore` (outside §10's list; additions within the plan's intent under the accepted D-461 S5S3-10 precedent; G2b); and `Domain/Import/RegisterPackage` (named in §10; the Step 2 class gains one public predicate over its unchanged constant).

They lie in §10's directories and tiers, inside Organisation, and are what §6.1 needs. The precedents are D-461 (S5S3-10: additions within the plan's intent) and D-460 (a) (a new migration file). **Since parent §10 makes a path outside its list a stop condition, acceptance of the new files is put to the Principal as gate G7, and every slice depends on it** (S4R-10, R21-4).

**Stop conditions:**
- a published contract proves insufficient;
- unclear GB-4 semantics;
- a lock or transaction change appears needed;
- the work would need Step 5;
- a cross-context persistence dependency in production code;
- the legacy-row test cannot be made to pass without weakening the Step 3 trigger;
- **the PostgreSQL character matrix contradicts §D's reading of the ARE escapes** (the SQL would need changing: back to the Principal, never an ad-hoc E-string or a weakened test);
- **a 500500 message or comment can only pass `OrganisationMigrationSetTest` by changing the guard** (R21-6);
- **real PostgreSQL contradicts the planned trigger/constraint ordering** (Rev 2.3): the plan assumes a BEFORE ROW trigger fires before the CHECK, unique and FK constraints (so all-NULL and partial-NULL INSERTs give P0001, and the Step 3 lines 642–646 keep their codes once the inputs are added). This is **documented reasoning, not yet verified behaviour**; the evidence comes from the Step 3 regression test and slice 4.3's RED/GREEN. If they disagree: **back to the Principal**; never change an expected SQLSTATE, weaken a test or redesign the trigger to make it pass;
- a new regression (the planned Step 3 test edits of §G are **not** one).

## I. Verification and evidence
- **Evidence:** 18 onward, one per slice, with `SHA256SUMS`, production-file hashes and **quoted failure names**.
- **Guide:** 11.
- **Records:** the story, status, roadmap, TODO view, `CONTEXT-publicdigit` and the session log.
- **Independent review** after 4.5, or per slice if the Principal prefers.

## J. Principal gates (recommendations follow the independent review)
| Gate | Question | Recommendation |
|---|---|---|
| **G1** | Confirm the +7 published-language entries for C-1 and GB-4: `RegisterAttestationLookup`, `PublishedLanguage\{RegisterAttestationAnswer, RegisterAttestationOutcome, PackageAttestationsAnswer, PackageAttestationsOutcome, PackageAttestation}`, `RegisterPackageAttestations`. **Already decided by D-457 Q-S5-13 (i)** (parent §6.6 lists exactly these). Ratchet ceilings 219/286 unchanged (`ArchitectureRatchetTest.php:49, 59`) | **Confirm**, subject to the ratchet's RED/GREEN in slice 4.1 |
| **G2a** | Persist importer and cited part through migration 500500 as designed in §D (Rev 2.2): nullable columns + the **never-NULL** all-or-nothing CHECK with the ASCII class as a **standard string in a nowdoc (never an E-string)** + the INSERT requirement (state checked first) and the exact UPDATE immutability in the trigger; **no `NOT VALID`, no `coalesce`**; the R21-6 wording rule; the legacy-row test with shape assertions; the character matrix at [CHECK]; all six partial-NULL cases at CHECK level (23514 + `org_import_runs_inputs`, **bound parameters, one transaction per case, never `E'…'`**, M3) and every trigger-path case pinned to **P0001 + message** | **Yes, as a design decision** (Rev 2.2 independently verified: no defect; M3 answered in Rev 2.3). Its PostgreSQL behaviour stays **unverified until slice 4.3's real RED/GREEN**, which is mandatory; a contradiction is a stop condition (§H) |
| **G2b** | The disclosed Step 3 contract extension: `ImportRunStore::open` / `ImportRunLifecycle::open` take `RunInputs`, which **validates itself with `RunInputs::isRunInputValue`, the single PHP home of the rule** (S4R-5, R21-1); `ImportRunRecord` unchanged, **limitation documented** (S4R-12); **the Step 3 test edits listed in §G "Step 3 regression" and no others** (R21-3; 21 test call sites plus `FakeImportRunStore::open`, M1); no change to `protect`, `underLock`, `end`, `interruptStale` or the lock; plus the one-argument S5S3F-6 fix, **declared GREEN at once and verified by the diff** (S4R-9) | **Yes** |
| **G3** | On pass, Step 4 opens no `running` run; the handover (i)–(iv) of §C | **Yes** |
| **G4** | Sequential reads with early stop; exceptions propagate, nothing recorded; an unlisted reason fails closed; the outcome and `CalendarRefusal` mappings are exhaustive, **pinned by the `cases()` tests of §G** (M2), with a `default` arm kept as a fail-closed safeguard that is unreachable by construction; lock loss → `ImportLockLost` | **Yes**, conditional on the `cases()` tests (M2) |
| **G5** | A **well-formed** never-submitted package id → the lock path, `package-unknown`, unrecorded. A **malformed** id (not `^[A-Za-z0-9._-]{1,64}$`, checked through `RegisterPackage::isPackageId`) → command validation failure before the lock (Principal decision, 2026-12-02) | **Yes** |
| **G6** (new, S4P-3) | Fixture: a test-only helper seeding attestations as Governance's own `seedAttestation` does (Domain `Resolution::record` + Governance store), confined to `tests/`, **with the named Governance doubles (`StubRecordingAuthority`, `InMemoryUnitsAsAt`), each attestation confirmed through the real C-1, and the fixture decided again at Step 5** (S4R-11) — a disclosed deviation from parent §8's "through Governance's commands". The alternative is `RecordResolutionHandler` (heavier set-up) | **(a), the test-only helper** |
| **G7** (S4R-10, corrected R21-4) | Accept the disclosed deviation from parent §10's file list (§H, corrected: the eight new Domain/Application/Ports types and migration 500500; `ExecuteAttestedImport` and the test helper are within §10), with the edits to accepted files listed separately (Step 3 files under D-461 S5S3-10; `RegisterPackage`). Every slice depends on G7 | **Accept** |

**Accepted constraints:** Q-S5-10 (a) blocks a disagreeing package for good (caveat C); lock-key collisions only refuse; "Found is not authority" (C-2 is S-4's concern in Step 5).

**Implementation risks:** the fixture's realism versus Governance's command path (G6); day-conversion correctness; the ratchet count; the legacy-row simulation; **PostgreSQL's ARE escape reading, documented but not yet executed** (R21-1; first proved by the [CHECK] matrix, a stop condition if contradicted); **the BEFORE-trigger/constraint ordering, likewise documented but not executed** (Rev 2.3 stop condition).

**Observations carried, not implemented:** S5S3-13, S5S3-11, S5S3F-4, S5S4-3 … 5, PBDIGIT-439, the assertion-count variance; S5S3F-6 unless G2b includes its fix; **the package/row/snapshot id pattern repeated in `RegisterPackage`, `ValidationSnapshot`, `ImportIdentifiers` and migration 500300** (identical today; consolidation outside Step 4); the database's behaviour for a bound interior NUL (not verified; PHP refuses first).

## K. Git and worktree
- Continue in `../nrna1-s5`. Check concurrent activity per slice.
- Never reset, rebase, delete or revert foreign commits (`e97f3612d` is handled at the merge gate).
- One commit per slice, plus documentation commits. **No merge or push.**

## L. Documentation (on implementation)
- `developer_guide/organisation/11_s5_step4_attestation_prechecks.md` and the index;
- evidence 18 onward;
- the story, DEVELOPMENT-STATUS, roadmap, TODO view, `.claude/CONTEXT-publicdigit.md` and the session log.

**Approval gate (history):** Rev 2.3 was prepared as a candidate. Rev 2.2 had been independently verified (fourth review, ACCEPT WITH CONDITIONS); Rev 2.3 answers its conditions.

**Approval (D-473, the Principal, 2026-12-02): Rev 2.3 APPROVED.** Gate decisions:

| Gate | Decision | Condition or boundary |
|---|---|---|
| G1 | ACCEPT | the ratchet must prove the +7 entries in slice 4.1 |
| G2a | ACCEPT AS DESIGN | real-PostgreSQL RED/GREEN is mandatory in slice 4.3 |
| G2b | ACCEPT | only the listed Step 3 contract, call-site and test changes and the S5S3F-6 fix |
| G3 | ACCEPT | no running run on a passing pre-check; the same-lock handover preserved |
| G4 | ACCEPT CONDITIONALLY | the `cases()` exhaustiveness tests with pinned counts are mandatory |
| G5 | ACCEPT | malformed ids refused before the lock; well-formed unknown ids take the lock path |
| G6 | ACCEPT option (a) | the test-only helper with every stated restriction |
| G7 | ACCEPT | only the eight enumerated new types and migration 500500, plus the disclosed accepted-file edits |

**Authorised: slice 4.1 only**, test-first. Slices 4.2–4.5, Step 5, merge, push, production migration and deployment are **not** authorised; completing 4.1 does not authorise 4.2. The conditions are decisions, not verified implementation evidence.

## Progress
- [x] Rev 2.3 approved; gates decided (D-473).
- [x] Slice 4.1 (authorised) — done, `4ebb12341` on `organisation/s5-thin-import-coordinator`; evidence 18, guide 11. Disclosed in evidence 18 §H: `PackageAttestationsList` is `none()` / `consistent(list)` / `conflicting(list)` rather than `read(outcome, list)` (same outcomes; no Governance enum in the port); the adapter's two mapping methods are `public static` for the `cases()` tests. G4's `cases()` condition is met for C-1 and GB-4; `CalendarRefusal` follows in 4.2.
- [x] Independent review of slice 4.1: ACCEPT WITH CONDITIONS (`docs/publicdigit/architecture/reviews/2026-12-02-pbdigit433-s5-step4-slice4-1-independent-review.md`); **accepted with conditions C1–C3 (D-474)**.
- [x] C1–C3 corrections made and evidenced (`cee20ba3e`, evidence 19); independently verified (`docs/publicdigit/architecture/reviews/2026-12-02-pbdigit433-s5-step4-slice4-1-conditions-verification.md`: VERIFIED WITH CONDITIONS); V1/V2 corrected; **slice 4.1 CLOSED (D-475).**
- [x] Slice 4.2 (**authorised, D-476**): `PreCheckRefusal`, `ImportPreChecks`, unit tests — done, `8ca004a28`; evidence 20, guide 11; faults G1–G8 caught; the `CalendarRefusal` `cases()` test completes D-473 G4; awaiting the Principal's review. Evidence 20 §G discloses a process incident (a denied setup command; one fault reverted by hand).
- [x] Independent review of 4.2: ACCEPT WITH CONDITIONS (`docs/publicdigit/architecture/reviews/2026-12-02-pbdigit433-s5-step4-slice4-2-independent-review.md`); **accepted with conditions (D-477)**; R42-1 (guide snippet), R42-2 (GB-4 near-equality test, planted trim/case faults RED, hashes before = after) and R42-3 (docblock) corrected in `f4930dce3` (evidence 21); **conditions closed; slice 4.2 CLOSED (D-478).**
- [x] Slice 4.3 readiness review (`docs/publicdigit/architecture/reviews/2026-12-02-pbdigit433-s5-step4-slice4-3-readiness-review.md`): READY WITH CONDITIONS; recorded with its controls (D-478).
- [x] Slice 4.3 (**authorised, D-479**, under D-478's controls F1–F3) — done, `3b30d0fdf`; evidence 22, guides 09/11. Real PostgreSQL: the trigger fires before the CHECK and `\v` in a standard string is the vertical tab (neither §H stop condition triggered); Step 3 lock test 29/108 unchanged; faults P1–P3, M1–M5 caught (hash before = after); F3 suites passed. Independent review ACCEPT WITH CONDITIONS (`docs/publicdigit/architecture/reviews/2026-12-02-pbdigit433-s5-step4-slice4-3-independent-review.md`); **accepted with conditions (D-480)**.
- [x] Slice 4.3 remediation (D-480): R43-1 (M2 mechanism), R43-2 (`RunInputs` message, text only, test-first), R43-3 (guide 09), O-1/O-4/O-5 (evidence), O-3 (per-column CHECK tests, planted faults Q1–Q3 each RED for its own column, hash restored) — `14d905870`, evidence 23; regression incl. the F3 suites rerun, all passed. Fresh independent verification (`docs/publicdigit/architecture/reviews/2026-12-02-pbdigit433-s5-step4-slice4-3-remediation-verification.md`): **ACCEPT**. **Slice 4.3 accepted and closed (D-481).**
- [x] Slice 4.4 (command, handler, `PreCheckResult`, `RegisterPackage::isPackageId`; **authorised, D-482**) — done, `930cfc2d2`; evidence 24, guide 11. R42-5 pinned at both hand-offs (faults K4, K5 caught); command validated before the lock (K1, K2); early stop, today once, no run on pass, failures propagate (K3, K6–K10); PostgreSQL end to end 10/66; Organisation PostgreSQL 195. Independent review ACCEPT WITH CONDITIONS (`docs/publicdigit/architecture/reviews/2026-12-02-pbdigit433-s5-step4-slice4-4-independent-review.md`); **accepted with conditions (D-483)**.
- [x] Slice 4.4 conditions (D-483): F-1 three PostgreSQL refusal tests (unavailable, unreadable, reference date in future; GREEN at once, tests only), F-2 evidence 25 (exact K1–K10 changes; K3 reconciled), O-6 guide, O-7 status — `3a86e4116`; Organisation PostgreSQL 198. Independent verification ACCEPT (`docs/publicdigit/architecture/reviews/2026-12-03-pbdigit433-s5-step4-slice4-4-remediation-verification.md`; reruns 13/90, 198/757, unit 19/103). **F-1, F-2 CLOSED; O-6, O-7 done; slice 4.4 CLOSED (D-484).** Observations kept in D-484:
  - **OBS-1:** K2's recorded count covers the handler test only. The command test's 7 failures are an inference; no fault was replanted;
  - **OBS-2:** redundant status wording; cosmetic.
- [x] Slice 4.5 (Step 4 close-out; **authorised, D-485**) — done, `c333484d0`; evidence 26, guide 11 close-out section. No production change. Results:
  - Organisation unit 569/1225;
  - Architecture: 0 failures; the 72 errors are all 08006 (not run, not "passed");
  - Organisation PostgreSQL 198/757;
  - **full default suite once: 815 tests, the 15 PBDIGIT-432 baseline failures identical by name, 0 errors**;
  - all 19 Step 4 production hashes match their evidence;
  - G7 file list and boundaries verified: Governance only through the translating published-language adapter, no `gov_` table, no outside caller.

  **Stopped for the independent review of Step 4 as a whole**; Step 4 acceptance is the Principal's.
- [x] Independent review of Step 4 as a whole: **ACCEPT WITH CONDITIONS** (`docs/publicdigit/architecture/reviews/2026-12-03-pbdigit433-s5-step4-as-a-whole-independent-review.md`); no BLOCKER or MAJOR. **Step 4 accepted with condition M-1 (D-486).**
- [x] M-1 corrected:
  - the story's stale Step 4 checklist line is fixed;
  - evidence 27 (`1e022413d`) corrects evidence 26 §H, and states §E's hashes as prefix matches (17 at 16 hex, 2 full), with full hashes at `c333484d0` recorded;
  - every S-5 record was reread whole.

  **M-1 closed; Step 4 accepted and closed (D-487).**
- [x] Step 4 accepted and closed (D-487).
- [ ] Step 5: drafting its plan authorised (D-488); `docs/plans/20261203-1217-s5-step5-attested-import-execution-plan.md` CANDIDATE Rev 1 carries the review's Q8 items. Step 5 implementation, production migration and production import execution: **NOT authorised**.

## Clarifications after approval (dated; the Rev 2.3 text above and its approval history are unchanged)
**2026-12-02, D-474 (the Principal, on the slice 4.1 review):**
1. **`PackageAttestationsList`** is `none()` / `consistent(list)` / `conflicting(list)` (with `unknown(reason)`), the approved Organisation-owned form of §C's `read(outcome None|Consistent|Conflicting, list)`: the same outcomes, no Governance enum in the port.
2. **Range ends (§G "PostgreSQL, adapter", test 10):** ordinals 0 and 3 652 058 and the refusal of −1 / 3 652 059 are tested **in unit tests only**: an accepted, explicit deviation (pure conversion arithmetic through `GovernanceDays`; the fixture's organ starts at day 10, so the lower end cannot be seeded). **PostgreSQL range-end verification is not claimed.** The four dates (1969-12-31, 1970-01-01, 2000-02-29, 2026-11-30) are round-tripped on PostgreSQL.
3. **G6:** besides the helper, two test-only techniques are accepted and disclosed: a raw INSERT of a damaged copy of a stored resolution (to reach `basis-not-established`) and a lock on Governance's decision-log head row (to reach `boundary-not-closed`). Neither is confirmable through C-1 as Found; both are Governance's own test techniques and stay in `tests/`.
4. **§G "Architecture":** the boundary checks live in `OrganisationImportBoundaryTest.php` and "no S-5 caller outside Organisation" in `OrganisationImportCallerTest.php`, the two names parent §10 lists; no other architecture test file.
5. **Records:** the story, DEVELOPMENT-STATUS, the roadmap and the TODO view are brought up to date per slice from now on (F41-7); the Step 4 close-out (4.5) still consolidates them.

**2026-12-02, D-477 (the Principal, on the slice 4.2 review):**
6. **R42-5, a slice 4.4 test invariant:** the cited part passed to `ImportPreChecks::packageAttestations` and `dates` must be the `AttestedPart` returned by the C-1 read (`CitedPartAnswer::part`) — never reconstructed, re-read or substituted between the stages. Slice 4.4 pins it with a handler test (e.g. a fake `AttestationReads` whose GB-4 list holds an agreeing part that is not the C-1 part must not satisfy the cited-part check).
7. **Planted-fault practice (R42-4):** a hash of every file to be touched before any planted fault, compared after restoration; used from evidence 21 on.

**2026-12-02, D-478 (the Principal, on the slice 4.3 readiness review; Rev 2.3 remains the governing design):**
8. **Controls binding on any authorised slice 4.3:**
   - **F1:** identity-on-UPDATE tests pair the input change with a valid transition and pin "identity never changes";
   - **F2:** the per-case CHECK discipline: explicit `beginTransaction()`, `SET LOCAL … replica`, one bound INSERT, read back before rollback, nothing after a refused statement, `rollBack()` in `finally`, never `$db->transaction(closure)`;
   - **F3:** harness regression adds `OrganisationMigrationsTest`, `MigrationApprovalPostgresTest` and `tests/Feature/Contexts/Governance/Organisational`.
9. **Observations for 4.3:** F4 (the `RunInputs` exception and the layer that refuses each importer value), F5 (one `ADD COLUMN` per column), F7 (the `\v` fault single-quoted), F8 (guide 09's `open()` example), F10 (the planted-fault split 4.3 / 4.4) are stated in 4.3's evidence. **F11:** no input-length limit, recorded only; nothing is introduced without a requirement and an authorised change.

**2026-12-03, D-489 (the Principal, on the S-5 Step 5 plan review; nothing above is rewritten):**
10. **The `today` of a pass (S5G-2 = (c)):** §C's dates bullet (line 199) and handover item 4 (line 233) are read as forbidding only an **implicit** reuse of the pre-check `today` as the recording date. D-457 Q-S5-6 (d) and parent plan §6.4 govern: the single `today` of a pass is passed **explicitly** to Step 5's execution and used for every new intent created in that run. Kept intents keep their original date on later retries.
11. **G3 (Q-A):** G3 ("a passing pre-check creates no running run") was Step 4-scoped. **For Step 5 it is superseded** by parent §6.2: a pass opens a `running` run, through `protect`, before any row. The Step 4 tests asserting G3 are rewritten in Step 5's slice 5.4; Step 4's evidence is not rewritten.
12. **D-486 O-2 (Q-B):** this plan's stale header ("Slice 4.1 only is authorised") is **left as historical text**, closed by D-489. The authority of record is the register (D-473 … D-489) and the Progress section.
