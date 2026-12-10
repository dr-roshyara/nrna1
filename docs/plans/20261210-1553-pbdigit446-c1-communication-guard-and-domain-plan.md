# PBDIGIT-446 C-1: the name-resolving Communication guard (C-1a) and the Communication domain foundation (C-1b) — EP-01 plan, Rev 1

- **Status:** **PROPOSED, Rev 1** — for an independent read-only review, then the Principal's decision. **Planning only: no test, no production code, no configuration has been changed.** C-1a and C-1b each need their own implementation GO; C-1b starts only after C-1a is accepted.
- **Story:** PBDIGIT-446 (epic PBDIGIT-406). **Owner:** Session A.
- **Engineering briefing: skipped — EKS-85 suspended for Session A (EKS-127 / G-3 decision record §12)**
- **Commissioned by:** the Principal's reviewer's "Principal review: PBDIGIT-446 C-0 merge and the next step — C-1 plan" (2026-12-10), forwarded by the Principal: *"If you agree, follow the prompts."* Agreed in full, with three verified corrections of fact (§2.3) and one design choice that differs from the instruction's wording (§2.4, Q-C1-1).
- **Branch for planning:** `election-flow-updated` at `3f0ba6773` (C-0 merged as `d3c5c0671`, D-550).

## 0. Revision history
| Rev | Date | Change |
|---|---|---|
| 1 | 2026-12-10 | First version |

## 1. Authority and sources inspected
| Source | What it gives this plan |
|---|---|
| D-548 (register §11.345) | S-7 plan Rev 2.4.1 approved; Q-1 … Q-15 answers; C-1 = the domain |
| D-549 (§11.346) + addendum | C-0 closed; **C-1's first RED**: name resolution instead of text matching; C0b2R-1 … 5; explicit published-contract allowlist; exact class inventory; C0b2R-6 a known limitation |
| D-550 (§11.347) | C-0 merged locally (`d3c5c0671`); no push |
| `docs/plans/20261210-0815-s7-newsletter-r1-plan.md` Rev 2.4.1 | §4 tactical design (Domain: `Series`, `Issue`, `SendSnapshot`, `Delivery`); §4.2 layer rules; §4.3 late opt-out; §4.4 the truthful delivery state machine; §8 C-1 row ("no K-7 predicate yet", S7R2-2); §9 minimum tests; §10 AC-1 … AC-11 |
| `docs/publicdigit/adr/ADR_20261210_1200_Communication_Context_And_Newsletter_R1_Boundaries.md` | the boundary; §2 items 1–9; amendments Q-4 and Q-15 |
| M-TDD-01 rev 4 (`docs/publicdigit/architecture/reviews/2026-11-12-m-tdd-01-rev2-membership-lifecycle-and-release-1-integration.md`) :185 | delivery states `queued → handed-to-provider → accepted \| rejected \| failed`, "never read"; amended for R1 by Q-15 |
| `docs/publicdigit/architecture/reviews/2026-12-10-pbdigit446-c0b-rechecks.md` | the exact text of C0b2R-1 … C0b2R-6 (§6 below quotes it) |
| `tests/Architecture/CommunicationBoundaryTest.php` (at `d3c5c0671`) | the current text-matching guard: 73 tests, 67 planted cases |
| `developer_guide/communication/01_c0_boundary_guard.md` | the guide to correct |
| `tests/Architecture/Support/MembershipSourceScan.php` | **the repository's established name-resolving scan**: `nikic/php-parser` + `NameResolver`; imports, aliases, groups, qualified and namespace-relative names, case-insensitive, comments and strings are not code; **a parse failure throws** |
| `tests/Architecture/baselines/published-language.json` + `tests/Architecture/Support/ArchitectureRatchet.php` (A-3) | **the authority on what is published** (38 entries) |
| `tests/Architecture/baselines/shared-contents.json` (A-6) | Shared is a closed list |
| `composer.json` / `composer.lock` | `nikic/php-parser` v5.9.0 is a **direct** dev dependency; `deptrac/deptrac` 4.7.2 present |
| `docs/implementation/Implementation_Process_v1.1_Draft.md` §EP-01, EP-03 | plan first; approval applies to the plan |
| `npm run engineering-path:classify` (EKS-77) | the risk tier (§9) |

## 2. Purpose, outcomes, and corrections of fact

### 2.1 Purpose
- **C-1a:** make the Communication boundary guard reason about **resolved PHP names**, not import text; enforce **only published, explicitly consumed** contracts of other contexts; replace name families by an **exact inventory**; fail closed on anything it cannot parse or resolve.
- **C-1b:** the **minimum Communication-owned domain** the approved design requires — `Series`, `Issue`, `SendSnapshot`, `Delivery` with their invariants — pure PHP, no other context, no Laravel, no persistence.

### 2.2 Measurable outcomes
- C0b2R-1 … C0b2R-5 each closed by a named test (§6); C0b2R-6 reduced and its residue documented.
- Every one of the 67 existing planted cases still flagged (regression), plus the new matrix (§7).
- The C-1b invariants (§8.3) each proven by a behavioural test; tenant isolation with two `TenantId`s.
- No new Architecture failure (compared **by test name** with the recorded baseline; not called a clean pass).

### 2.3 Corrections of fact to the commissioning review (verified)
1. **"Identify every currently allowed Organisation published contract."** Verified: the A-3 authority `published-language.json` lists **one** Organisation type, `App\Contexts\Organisation\Application\Published\RootUnitIdentity`. The eleven K-4, calendar and contact types under `app/Contexts/Organisation/Application/Published/` (`MembersOfScopeAsAt`, `MembersOfScopeAnswer`, `MembersOfScopeRefusal`, `MemberOfScope`, `ScopeInterval`, `OrganisationCalendarQuery`, `LocalDateAnswer`, `CalendarRefusal`, `PersonContactQuery`, `ContactAnswer`, `ContactStatus`) are **not listed**. Their listing is planned for C-2 (S-7 Q-6, "the listing"), when the first adapter needs them. **So C-1's consumer allowlist starts empty for real code**; the positive controls use fixtures (§7).
2. **Published is not enough.** `published-language.json` also lists **Membership** types (`CoverageKnownAt`, `CoverageKnownAtAnswer`, …, `MemberId`, `PersonRef`, `Instant`). Communication must never consume them (D-210; CR-02:37). The prohibited inventory **overrides** publication (§5.3).
3. **C0b2R-6 is largely closable**, not only a known limitation: with resolved names, an unqualified name inside `namespace App\Models;` resolves to `App\Models\…`, and default-deny of the legacy application namespaces covers `App\Traits`, `App\Observers`, `App\Console\Commands`. Only names built at runtime (concatenation, `class_alias` with computed strings) remain undetectable (§6).

### 2.4 Where this plan differs from the instruction's wording (for the Principal: Q-C1-1)
The instruction says "PHP-tokenizer-based name resolution". **Canonical discovery (ES-005.4: consume or extend, never a second)** found that the repository already resolves names with **`nikic/php-parser` and its `NameResolver`** (`MembershipSourceScan`, used by three guards). php-parser is built on PHP's own tokenizer (`PhpToken`) and adds a tested resolver for exactly the cases the instruction lists. A hand-written `token_get_all` resolver would be a second, weaker mechanism. **Recommendation: use php-parser's `NameResolver`.** If the Principal requires raw `token_get_all`, C-1a's tests stay the same; only the implementation changes.

## 3. Scope and non-goals
**In scope:** C-1a (guard) and C-1b (domain), as specified; the guide correction; evidence; records.
**Non-goals:** any Application use case, port or adapter (C-2/C-3); G-1; O-1; any Governance or Organisation file; listing anything in `published-language.json`; persistence, migration, provider, config, route, job, command, logger (Q-14); the K-7 predicate (S7R2-2); audience acquisition, authority checks, contact lookup, delivery to a provider; changing `MembershipSourceScan` or another context's guard.

## 4. DDD design
- **Ownership (unchanged, D-548):** Communication owns series (a local operational record), issues, send snapshots, deliveries and per-series opt-outs. **Governance** owns designation and authority (G-1). **Organisation** owns the audience (K-4), the calendar and "now" (O-1), and contacts.
- **C-1b models only Communication's facts.** Answers from other contexts enter the domain only as **Communication-owned evidence values** (`AnswerEvidence`: source, label, `closedThrough`), never as their types. No K-7 predicate (its vocabulary waits for G-1, S7R2-2). No authority decision in the domain: the domain records that a send was authorised by evidence supplied by the Application layer (C-2).
- **Operational `Series` ≠ designation.** The domain's `Series` holds `seriesRef`, its organisation, open/closed, and opt-outs. It never creates, checks or changes a designation (Q-13 (b)).

## 5. Hexagonal design and the guard specification (C-1a)

### 5.1 Dependency rules the guard enforces (from S-7 §4.2; ADR §2)
| Layer of the Communication file | May reference |
|---|---|
| Domain | Communication's own names; Shared (A-6 list); PHP built-ins |
| Application | the above; Communication's own ports |
| Infrastructure | the above; **another context's name only if it is in Communication's consumer allowlist AND in `published-language.json`** |
| any file, any layer | never a prohibited name (§5.3) and never a forbidden table (§5.4) |
Framework use per layer (Illuminate in Domain, facades and Eloquent in Application) stays with the **A-1/A-2 ratchet**; the C-1a guard does not duplicate it.

### 5.2 Name resolution (`tests/Architecture/Support/CommunicationDependencyScan.php`, new)
- Parse every `.php` file under `app/Contexts/Communication` with `ParserFactory::createForNewestSupportedVersion()`; traverse with `NameResolver`. **A parse error is a violation** ("unparseable: <path>"), never a skip (fail closed).
- Collect, lower-cased and without leading `\`:
  - every resolved class-like name (`Node\Name` in class positions: `new`, static calls, `instanceof`, type declarations, `extends`/`implements`, attributes, `catch`, `::class`);
  - every `use` item, of every kind (class, `function`, `const`), with groups expanded and **whole-namespace imports** (a `use` whose resolved name is a namespace prefix of another collected name, or of any inventory/allowlist entry);
  - every string literal that looks like a qualified class name (`App\…` or `\App\…`, single or doubled backslashes; normalised) — class names in strings (`class_alias('App\\Models\\User', …)`, container keys).
- Unqualified function and constant calls that the resolver cannot attribute (PHP's global fallback) are ignored as functions and constants, not classes.
- `self`/`static`/`parent` resolve to the enclosing class (the `MembershipSourceScan` precedent).

### 5.3 Classification (default deny)
For each collected name N:
1. `app\contexts\communication\…` → allowed.
2. `app\contexts\shared\…` → allowed (A-6 governs Shared's contents).
3. N, or any namespace prefix of N, in the **prohibited inventory** → violation, **even if published**. The inventory, verified against `app/` on 2026-12-10:
   - **the Membership context**: `App\Contexts\Membership` (whole namespace; D-210);
   - **membership-family and user models**: `App\Models\Member`, `App\Models\MemberImportJob`, `App\Models\MembershipApplication`, `App\Models\MembershipFee`, `App\Models\MembershipPayment`, `App\Models\MembershipRenewal`, `App\Models\MembershipType`, `App\Models\ElectionMembership`, `App\Models\CommitteeMemberProjection`, `App\Models\User`, `App\Models\OrganisationUser`, `App\Models\UserOrganisationRole`;
   - **the legacy newsletter** (15 classes): `App\Models\OrganisationNewsletter`, `App\Models\NewsletterRecipient`, `App\Models\NewsletterAuditLog`, `App\Models\NewsletterAttachment`, `App\Services\NewsletterService`, `App\Services\LegacyNewsletterFreeze`, `App\Jobs\SendNewsletterBatchJob`, `App\Jobs\DispatchNewsletterBatchJob`, `App\Mail\OrganisationNewsletterMail`, `App\Events\Newsletter\NewsletterEmailSent`, `App\Events\Newsletter\NewsletterEmailFailed`, `App\Listeners\Newsletter\UpdateNewsletterCounters`, `App\Http\Controllers\Membership\OrganisationNewsletterController`, `App\Http\Controllers\NewsletterUnsubscribeController`, `App\Exceptions\InvalidNewsletterStateException` *(all 27 inventory classes verified to exist in `app/` on 2026-12-10; L2 keeps it so)*.
4. `app\contexts\<other>\…` → allowed **only** in `Communication/Infrastructure/` **and** only if N is in `CONSUMER_ALLOWLIST` **and** in `published-language.json`; otherwise a violation (Domain, Infrastructure, or an unpublished Application class of another context — all rejected).
5. any other `app\…` name (the legacy application layer: `App\Models`, `App\Services`, `App\Http`, `App\Traits`, `App\Observers`, `App\Console`, …) → **violation** (default deny; closes most of C0b2R-6). The inventory in 3. gives the precise diagnostic; 5. guarantees nothing outside it slips through.
6. any other name (PHP built-ins, vendor namespaces) → allowed by this guard (framework rules belong to A-1/A-2).

**`CONSUMER_ALLOWLIST`** (in the test, exact FQCNs) is **empty in C-1**. A test asserts every entry is in `published-language.json`, so an entry cannot be admitted before the providing context publishes it. **Admission procedure:** (1) the providing context lists the type in `published-language.json` under its own decision (A-3); (2) a Communication slice adds it to `CONSUMER_ALLOWLIST` in the same commit as the adapter that needs it, with a planted case; (3) review. Governance types are admitted only after G-1.

### 5.4 Text rules kept (tables and non-PHP files)
- Tables are text (SQL), so the exact `TABLES` list and both table rules stay, **with PCRE errors failing closed** (`preg_match() === false` or `preg_last_error() !== PREG_NO_ERROR` → violation; C0b2R-5).
- Non-PHP files (README, `.sql`, Markdown) keep the text scan for qualified class names in the inventory and for tables.
- **Removed:** the `is_dir`-based namespace-import check (C0b2R-2, C0b2R-3) and the regex import rules, superseded by resolution.

## 6. C0b2R closure matrix (exact findings quoted from the re-check record)
| Finding (verbatim) | Closed by | Test |
|---|---|---|
| **C0b2R-1** "whitespace around the group separator (`use App\Contexts \{Membership\…};`, `use App\Models \{User};`) escapes every rule — valid PHP" | the parser normalises names | `whitespace_around_group_separator_is_resolved` (both forms) |
| **C0b2R-2** "a comment inside the `use` (`use /* x */ App\Models;`); a lower-case deeper namespace (`use App\Http\controllers;`) — `is_dir` is case-sensitive" | comments are not code; names compared lower-case; no file-system check | `comment_inside_use`, `lower_case_namespace_import` |
| **C0b2R-3** "the folder check depends on which folders exist and on the file system's case rules — fails closed; to be stated in the guide" | the folder check is removed; whole-namespace imports are detected from names | `namespace_import_detected_without_filesystem`; guide states the change |
| **C0b2R-4** "aliases of published classes are blocked; the guide's sentence on Shared aliases does not match the behaviour" | aliases resolve to their target; an allowlisted published class may be aliased; Shared aliases allowed | positive fixture `alias_of_allowlisted_published_class_is_allowed`; `shared_alias_allowed`; guide sentence corrected |
| **C0b2R-5** "`preg_match() === 1` treats a PCRE error as 'no match' (should fail closed); quadratic cost only on pathological input" | PCRE errors and parse errors are violations; no regex on imports | `pcre_error_fails_closed` (backtrack limit lowered in the test), `unparseable_file_fails_closed` |
| **C0b2R-6** "names built by concatenation, unqualified names inside `namespace App\Models;`, and membership-linked classes in other roots (`App\Traits`, `App\Observers`, `App\Console\Commands`)" | unqualified names resolve (closed); other roots by default deny (closed); **runtime-built names remain undetectable** (documented limit) | `unqualified_name_in_legacy_namespace`, `other_legacy_roots_denied` |

## 7. TDD sequence and test matrix — C-1a
**Order:** (1) write `tests/Architecture/CommunicationDependencyScanTest.php` with the matrix below against a **stub** `CommunicationDependencyScan` that returns no violations → **RED** (every negative case fails for "not detected"; positives pass vacuously, which the RED record states); (2) implement the scan → **GREEN**; (3) switch `CommunicationBoundaryTest`'s tree test to the scan; keep all 67 planted cases as regression (their expected rule names are mapped in the RED record); (4) planted faults against the real tree; (5) regression; (6) evidence; (7) independent review.

| # | Case | Expected |
|---|---|---|
| N1 | `use App\Contexts\Membership\Domain\X;` in Domain | violation (Membership) |
| N2 | grouped `use App\Contexts\{Membership\X};` | violation |
| N3 | C0b2R-1: `use App\Contexts \{Membership\X};` and `use App\Models \{User};` | violation each |
| N4 | C0b2R-2: `use /* x */ App\Models;` + `Models\User::find()` | violation |
| N5 | C0b2R-2: `use App\Http\controllers;` (lower case) | violation |
| N6 | `use App\Contexts as C; new C\Governance\Application\X();` | violation (unpublished Application) |
| N7 | `App\Contexts\Organisation\Domain\…` in Infrastructure | violation |
| N8 | `App\Contexts\Organisation\Application\Published\MembersOfScopeAsAt` in Infrastructure, **not** allowlisted / not listed | violation |
| N9 | same, in Domain, even if allowlisted (fixture) | violation (layer) |
| N10 | a published **Membership** type (`App\Contexts\Membership\Application\Organisational\CoverageKnownAt`), allowlisted in a fixture | violation (inventory overrides) |
| N11 | each of the 15 legacy-newsletter classes and 12 models, by `use`, `new`, `::class`, type declaration, `catch`, attribute | violation each |
| N12 | `class_alias('App\\Models\\User', 'U')` (string) | violation |
| N13 | C0b2R-6: `namespace App\Models; … new User();` in a Communication file | violation |
| N14 | `use App\Traits\EnsuresVoterMembership;`, `App\Observers\…`, `App\Console\Commands\…` | violation (default deny) |
| N15 | `use function App\Contexts\Membership\f;` / `use const …` | violation |
| N16 | an unparseable PHP file | violation "unparseable" |
| N17 | C0b2R-5: a pattern hitting the PCRE backtrack limit | violation, not silence |
| N18 | each forbidden table: quoted, `public.`, alias, SQL keyword forms (the existing cases) | violation |
| P1 | Communication's own classes, grouped, aliased | allowed |
| P2 | `App\Contexts\Shared\Domain\ValueObjects\TenantId` (incl. `as T`) | allowed |
| P3 | PHP built-ins (`\DateTimeImmutable`, `\InvalidArgumentException`, enums) | allowed |
| P4 | a fixture: allowlisted **and** listed published class in Infrastructure, plain and aliased (C0b2R-4) | allowed |
| P5 | `newsletter_series_id` column; `communication_newsletter_deliveries` table; class `NewsletterIssue` in Communication | allowed |
| P6 | `FunctionalAct::sendNewsletter` as a **string or method name** | allowed (not a class reference) |
| L1 | every `CONSUMER_ALLOWLIST` entry is in `published-language.json` | holds (vacuous today; planted fixture proves it fails) |
| L2 | every inventory class exists in `app/` (the list is grounded) | holds |
**Untested by design:** names built at runtime; reflection; `eval`.

## 8. C-1b: the Communication domain foundation

### 8.1 Files (Domain only, `app/Contexts/Communication/Domain/Newsletter/`)
`Series`, `SeriesRef`, `Issue`, `IssueId`, `SendKey` (the idempotency key), `SendSnapshot`, `Recipient`, `RecipientRef`, `AnswerEvidence`, `Delivery`, `DeliveryState` (enum), `ExclusionReason` (enum), `ProviderOutcome` (enum: `NotReceived`, `Accepted`, `Rejected`, `Pending`, `Indeterminate`), `AttemptToken`, `InvalidNewsletterValue`, `NewsletterTransitionRefused`. `TenantId` from Shared. Each is in scope because S-7 §4 Domain names it or its invariant needs it; nothing else is added.

### 8.2 TDD
Per behaviour: RED (the test fails because the behaviour is missing — a missing class counts only when the test asserts behaviour, never existence), minimum GREEN, refactor, regression. Tests in `tests/Unit/Contexts/Communication/Domain/Newsletter/` (`SeriesTest`, `IssueTest`, `SendSnapshotTest`, `DeliveryTest`, `TenantIsolationTest`), no database, no Laravel.

### 8.3 Invariants and their tests
| # | Invariant (source) | Test |
|---|---|---|
| D-1 | A `Series` belongs to one organisation (`TenantId`); a closed series refuses drafts and sends (S-7 §4; Q-13 withdrawal) | `SeriesTest` |
| D-2 | Opt-out per series by `RecipientRef`; re-subscribe allowed; idempotent (Q-7) | `SeriesTest` |
| D-3 | `Issue`: non-empty subject; **plain-text** body (Q-9); editable only as draft; **sent once** (S-7 §4) | `IssueTest` |
| D-4 | Repeat semantics (S7P-13): the same `SendKey` returns the existing send; a different send of a sent issue is refused | `IssueTest` |
| D-5 | `SendSnapshot` is immutable; holds τ (epoch µs), d (`Y-m-d`), recipients `{RecipientRef, inclusion basis}` unique per person, and `AnswerEvidence` for K-4, K-5, K-7 (source, label, `closedThrough`); **no address**: `RecipientRef` rejects values that look like addresses (`@`) (ADR §2 item 6; AC-5) | `SendSnapshotTest` |
| D-6 | An empty recipient set is a **complete** snapshot (zero deliveries), never a failure (S-7 §4) | `SendSnapshotTest` |
| D-7 | `Delivery` per (issue, recipient): states `queued`, `handed-to-provider`, `accepted`, `rejected`, `failed`, `excluded(reason)`, `outcome-unknown` (M-TDD-01 :185 + Q-15) | `DeliveryTest` |
| D-8 | Claim only from `queued`, or `failed` below the bound, with no open attempt; a second claim is refused (S7R23-1, S7R23-5) | `DeliveryTest` |
| D-9 | At claim, an opted-out recipient → `excluded(opted-out)` and the attempt cleared (§4.3; the linearisation itself is C-4's PostgreSQL test) | `DeliveryTest` |
| D-10 | A result applies only with the matching `AttemptToken` (compare-and-set); a stale token changes nothing (S7R24-4) | `DeliveryTest` |
| D-11 | Mapping: `NotReceived` → `failed` (`attempts`+1); `Accepted` → `accepted`; `Rejected` → `rejected`; `Pending` → `handed-to-provider`; `Indeterminate` → `outcome-unknown`, **never `failed`** (S7R23-2) | `DeliveryTest` |
| D-12 | `handed-to-provider` is never recorded without a provider outcome (S-7 §4.4) | `DeliveryTest` |
| D-13 | Sweep: an open attempt older than the lease → `outcome-unknown` (token kept); `outcome-unknown` is never claimable; a late definite outcome with the matching token supersedes it (S7R23-3) | `DeliveryTest` |
| D-14 | Tokens cleared for `failed`, `accepted`, `rejected`, `handed-to-provider`; kept only for `outcome-unknown` (S7R24-3) | `DeliveryTest` |
| D-15 | `accepted` and `rejected` are terminal; a failure is never `accepted`; `handed-to-provider` terminal in R1 (S7R24-5) | `DeliveryTest` |
| D-16 | Tenant isolation: an issue of organisation A cannot be added to a series of B; a delivery of A's issue cannot be built for B (CLAUDE.md Rule 9) — two `TenantId`s | `TenantIsolationTest` |
| D-17 | Domain exceptions carry no personal data (no `RecipientRef` value in messages) (S-7 §9) | each test file |
**Untested by design in C-1b:** the advisory lock and the claim race (C-4, PostgreSQL), persistence and compare-and-set in SQL (C-3), authority, audience and calendar (C-2), the provider (C-3).

## 9. Risk classification
`npm run engineering-path:classify` on the intended paths printed **R2** ("plan required (EP-01)"): R2 for `app/Contexts/Communication/Domain/Newsletter/*` (domain layer of a bounded context) and `tests/Architecture/**` (architecture fitness functions and invariant guards); R0 for unit tests, the guide and evidence. **Tier: R2.** The tier is not lowered for a test-only C-1a: it changes an invariant guard.

## 10. File allowlist
| Slice | File | Why |
|---|---|---|
| C-1a | `tests/Architecture/Support/CommunicationDependencyScan.php` (new) | the resolving scan (§5.2); a new class rather than a change to `MembershipSourceScan`, which other contexts' guards use (Q-C1-3) |
| C-1a | `tests/Architecture/CommunicationDependencyScanTest.php` (new) | the matrix (§7) |
| C-1a | `tests/Architecture/CommunicationBoundaryTest.php` (modify) | tree test on the scan; allowlist and inventory; existing planted cases kept |
| C-1a | `developer_guide/communication/01_c0_boundary_guard.md` (modify), `02_c1a_name_resolving_guard.md` (new), `00_index.md` (modify) | the C0b2R-3/-4 corrections; the published-allowlist sentence now true; the C-1a guide |
| C-1a | `docs/publicdigit/communication/evidence/<date>-pbdigit446-c1a/` (new) | evidence |
| C-1b | `app/Contexts/Communication/Domain/Newsletter/*.php` (the 16 files of §8.1) | the domain |
| C-1b | `tests/Unit/Contexts/Communication/Domain/Newsletter/*Test.php` (5 files) | the invariants |
| C-1b | `developer_guide/communication/03_c1b_domain.md` (new), `00_index.md` | guide |
| C-1b | `docs/publicdigit/communication/evidence/<date>-pbdigit446-c1b/` (new) | evidence |
| both | the register, PBDIGIT-446, this plan, `.claude/CONTEXT-publicdigit.md`, the session log | records |
**Nothing else.** In particular: no `published-language.json`, no `bounded-contexts.yaml`, no `config/`, `routes/`, `database/`, Governance or Organisation file. If one becomes necessary: stop (§13).

Before C-1a's GO is executed, the **interim guide correction** (Q-C1-4) may be made in the C-1a commit; it states that the published-contract allowlist is a C-1 obligation **not enforced by C-0**.

## 11. Acceptance criteria
**C-1a:**
| # | Criterion | Evidence |
|---|---|---|
| A1 | Every N-case flagged, every P-case allowed, L1/L2 hold | `CommunicationDependencyScanTest` output; RED and GREEN records |
| A2 | C0b2R-1 … 5 each closed by its named test; C0b2R-6 residue documented | matrix §6 against test names |
| A3 | All 67 earlier planted cases still flagged | mapping table in the RED record |
| A4 | Planted faults against the real tree (Domain, Application, Infrastructure, `.md`, `.sql`) flagged; controls allowed; tree clean after | fault files with sources and HEAD |
| A5 | Parse and PCRE errors are violations | N16, N17 |
| A6 | No new Architecture failure, compared **by test name** with the baseline; context map OK; knowledge-lint OK | name diff; outputs |
| A7 | The guide no longer states anything the guard does not do | review |

**C-1b:**
| # | Criterion | Evidence |
|---|---|---|
| B1 | D-1 … D-17 each proven by a behavioural test | test output; matrix |
| B2 | The domain references only Communication, Shared and PHP (the C-1a guard; A-1 ratchet unchanged) | guard + ratchet output |
| B3 | No address in the snapshot (D-5); no personal data in exceptions (D-17) | tests |
| B4 | Tenant isolation with two `TenantId`s (D-16) | test |
| B5 | Planted faults: e.g. remove the token check → D-10 fails; map `Indeterminate` to `failed` → D-11 fails | fault records |
| B6 | No new failure in the Communication, Architecture (by name) and Unit Communication runs | outputs |

## 12. Evidence (both slices)
Every run records the commit under test (HEAD, plus "uncommitted changes" when before the commit), the exact command, the exit status and the output; planted-fault sources kept; Architecture failures compared by test name with `docs/publicdigit/organisation/evidence/2026-12-09-pbdigit445-k4a3/arch/arch-failing.txt`; paths redacted; `SHA256SUMS`. Tests run in a dedicated worktree and branch (`communication/pbdigit446-c1a`, then `…-c1b`), never in the main tree; `bootstrap/cache/services.php` restored after runs.

## 13. Dependencies, blockers and stop conditions
- **Dependencies:** none outside Communication for C-1a and C-1b. G-1 and O-1 are not needed (C-1 has no adapter). C-2 stays blocked on G-1 and O-1.
- **Production:** PBDIGIT-444 remains a blocker; nothing here changes that.
- **Stop and return to the Principal if:** the approved S-7 design and the code conflict; a needed contract is unpublished; any Governance, Organisation, Membership or shared-baseline file would change; a cross-context internal dependency seems necessary; the file allowlist must grow; a decision boundary is ambiguous; a RED fails for a reason other than the missing behaviour; the classifier or EP-01 cannot be applied.

## 14. Authorisation, review and open questions
**Plan approval is not an implementation GO.** Sequence: independent read-only review of this plan → the Principal's decision on the plan and Q-C1-1 … 5 → **GO for C-1a** → C-1a review and acceptance → **GO for C-1b** → C-1b review and acceptance. No push; no cleanup.

| # | Question | Recommendation |
|---|---|---|
| **Q-C1-1** | Name resolution: php-parser `NameResolver` (the repository's established mechanism, built on PHP's tokenizer) or a hand-written `token_get_all` resolver | **php-parser** (§2.4) |
| **Q-C1-2** | The consumer allowlist is checked against `published-language.json` (A-3) rather than kept as an independent list of "published" types | **yes** — A-3 stays the single authority (§5.3) |
| **Q-C1-3** | A new `CommunicationDependencyScan` rather than extending `MembershipSourceScan` | **new class**, to leave other contexts' guards untouched; a later shared extraction is a separate, reviewed refactoring |
| **Q-C1-4** | The guide correction (the allowlist is a C-1 obligation) is made in C-1a's commit, where the allowlist becomes enforced | **yes** — no separate documentation change to closed C-0 |
| **Q-C1-5** | `SendSnapshot` records other contexts' answers only as Communication-owned `AnswerEvidence` (source, label, `closedThrough`), with no K-7 predicate in C-1b | **yes** (S7R2-2; ADR §2) |

**Assumptions:** the 15 legacy-newsletter classes and 12 models are the complete inventory today (L2 re-verifies); `TenantId` stays in Shared's A-6 list; the retry bound and lease are constructor parameters of the domain (their values are set in C-3).

## 15. Progress
- [x] Sources inspected (§1); canonical discovery (§2.3, §2.4); classifier R2 (§9)
- [x] Rev 1 written
- [ ] Independent read-only review
- [ ] The Principal's decision (plan; Q-C1-1 … 5)
- [ ] C-1a GO · implementation · review · acceptance
- [ ] C-1b GO · implementation · review · acceptance

## 16. Traceability
D-548 · D-549 (+ addendum) · D-550 · S-7 plan Rev 2.4.1 §4, §4.2–§4.4, §8, §9, §10 · ADR_20261210_1200 · M-TDD-01 rev 4 :185 · S7R2-2, S7P-13, S7R23-1/2/3/5, S7R24-3/4/5 · C0b2R-1 … 6 · A-1/A-2/A-3/A-6 · ES-005.4 · EP-01, EP-03, EKS-77 · PBDIGIT-446, PBDIGIT-406, PBDIGIT-444, PBDIGIT-398.
