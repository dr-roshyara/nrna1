# PBDIGIT-446 C-1: the name-resolving Communication guard (C-1a) and the Communication domain foundation (C-1b) — EP-01 plan, Rev 2.1

- **Status:** **PROPOSED, Rev 2.1 — ready for the Principal's decision.** Review of Rev 1: ACCEPT WITH CONDITIONS (C1P-1 … 12) → Rev 2; re-check of Rev 2: VERIFIED WITH OBSERVATIONS (C1P2-1 … 6) → applied here. **Planning only: no test, no production code, no configuration has been changed.** C-1a and C-1b each need their own implementation GO; C-1b starts only after C-1a is accepted.
- **Story:** PBDIGIT-446 (epic PBDIGIT-406). **Owner:** Session A.
- **Engineering briefing: skipped — EKS-85 suspended for Session A (EKS-127 / G-3 decision record §12)**
- **Commissioned by:** the Principal's reviewer's "Principal review: PBDIGIT-446 C-0 merge and the next step — C-1 plan" (2026-12-10), forwarded by the Principal: *"If you agree, follow the prompts."* Agreed in full, with three verified corrections of fact (§2.3) and one design choice that differs from the instruction's wording (§2.4, Q-C1-1).
- **Branch for planning:** `election-flow-updated` at `3f0ba6773` (C-0 merged as `d3c5c0671`, D-550).

## 0. Revision history
| Rev | Date | Change |
|---|---|---|
| 2.1 | 2026-12-10 | Re-check of Rev 2 (C1P2-1 … 6, §20): name-kind classification without autoloading for the Domain rule; explicit order of evaluation; non-`.php` files with `<?php` refused; inversion citations corrected; `AnswerEvidence` shape aligned; numbering |
| 2 | 2026-12-10 | Review of Rev 1 (C1P-1 … 12, §19): every resolved name position; Domain purity and layer direction enforced; inversions of existing assertions declared and RED also run against the C-0 guard; contact outcomes and late definite outcomes in the domain; allowlist limited to Application contracts, Governance machine-gated, Platform raised (Q-C1-6), the reversal stated; `AnswerEvidence` shape provisional; namespace-declaration rule; simplified namespace imports; behaviour changes stated; ubiquitous-language renames; domain ↔ C-3 link; housekeeping (README, Risks, Next actions, N17 setup) |
| 1 | 2026-12-10 | First version (`0b044dc3b`) |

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
| `tests/Architecture/Support/MembershipSourceScan.php` | the repository's established use of `nikic/php-parser` + `NameResolver` — **in `creationViolations()` only** (its `violations()` is text matching): imports, aliases, groups, qualified and namespace-relative names, case-insensitive; comments and strings are not code; **a parse failure throws** |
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
- **C-1b models only Communication's facts.** Answers from other contexts enter the domain only as **Communication-owned evidence values** (`AnswerEvidence`, shape in §8.4: source, label, `rule`, `closedThrough` and its unit — §8.4), never as their types. No K-7 predicate (its vocabulary waits for G-1, S7R2-2). No authority decision in the domain: the domain records that a send was authorised by evidence supplied by the Application layer (C-2).
- **Operational `Series` ≠ designation.** The domain's `Series` holds `seriesRef`, its organisation, open/closed, and opt-outs. It never creates, checks or changes a designation (Q-13 (b)).

## 5. Hexagonal design and the guard specification (C-1a)

### 5.1 Dependency rules the guard enforces (from S-7 §4.2; ADR §2)
| Layer of the Communication file | May reference |
|---|---|
| Domain | Communication's own names; Shared (A-6 list); PHP built-ins |
| Application | the above; Communication's own ports |
| Infrastructure | the above; **another context's name only if it is in Communication's consumer allowlist AND in `published-language.json`** |
| any file, any layer | never a prohibited name (§5.3) and never a forbidden table (§5.4) |
**Domain purity and direction (C1P-2), enforced by the guard, not only by the A-1/A-2 ratchet** (A-1 catches only `Illuminate\`, `Laravel\`, `App\Models\`): a Domain file may name **only** Communication `Domain` classes, Shared **`Domain`** classes in the A-6 list, and PHP's **internal names** — decided **by name kind, without autoloading** (C1P2-1): a class-like name is internal only if `class_exists`/`interface_exists`/`trait_exists`/`enum_exists($n, false)` is true (internal classes are always loaded) **and** `ReflectionClass::isInternal()`; a function name only if `function_exists($n)` and `ReflectionFunction::isInternal()`; a constant only if it is in `get_defined_constants(true)` outside the `user` group. **A name that resolves to none of these is a violation in a Domain file** (unresolvable fails closed; e.g. a not-yet-written class must be in Communication's own namespace, rule 1); any vendor name (`Carbon\…`, `Ramsey\…`) and Shared `Infrastructure`/`Application` are violations. **Direction inside Communication:** Domain → own Domain only; Application → own Domain and Application (ports); Infrastructure → any own layer. Facades and Eloquent in Application stay with A-2.

### 5.2 Name resolution (`tests/Architecture/Support/CommunicationDependencyScan.php`, new)
- Parse every `.php` file under `app/Contexts/Communication` with `ParserFactory::createForNewestSupportedVersion()`; traverse with `NameResolver`. **A parse error is a violation** ("unparseable: <path>"), never a skip (fail closed).
- **Which files:** every `.php` file under `app/Contexts/Communication` is parsed; **a non-`.php` file containing `<?php` (`.inc`, `.blade.php`, `.PHP`, Markdown with a PHP example) is refused by rule 0** (C1P-9 (b), C1P2-3); all files get the text rules (§5.4).
- **Collect every `Node\Name` after resolution** (C1P-1), lower-cased, without the leading `\`, in every position — `new`, static calls, **class constant fetches, static property fetches**, `instanceof`, types (incl. nullable, union, intersection), `extends`/`implements`, **`TraitUse` and its adaptations**, attributes, `catch`, `::class`, **qualified function calls and qualified constant fetches**, `use` items of every kind (`function`, `const`; groups expanded with each item) — **except**: (a) unqualified function and constant names that carry only the `namespacedName` fallback; (b) a `GroupUse` prefix on its own (classified through its expanded items); (c) the `Namespace_` declaration, which has its own rule (§5.3 rule 0).
- **Strings:** `String_`, `InterpolatedStringPart`, heredoc and nowdoc values are scanned **case-insensitively** for `app\…` qualified names (single or doubled backslashes, normalised), each classified like a name (`class_alias('App\\Models\\User', …)`, container keys).
- **Whole-namespace imports (C1P-8):** no special detection. Each `use` item is classified like any name: `use App\Models;` is a legacy `App\` name → violation; `use App\Contexts\Organisation\Application\Published as P;` is not an exact allowlisted class → violation. **Namespace aliases of published namespaces therefore fail closed** (documented; test N28).
- **Not names any more (C1P-9 (a)):** class names in PHP **comments and docblocks** are not flagged (C-0 flagged them as text). Tables in comments stay flagged by the text rule.
- `self`/`static`/`parent` resolve to the enclosing class (the `MembershipSourceScan` precedent).

### 5.3 Classification (default deny)
**Rule 0 (C1P-7; C1P2-3):** every `.php` file's `namespace` lies under `App\Contexts\Communication\` and matches its path (PSR-4); otherwise a violation. **Any non-`.php` file under Communication that contains `<?php` is itself a violation** (Communication has no templates; PHP examples belong in `developer_guide/`). **Order of evaluation (C1P2-2), first match decides:** rule 0 → rule 3 (prohibited inventory, for the precise diagnostic) → **layer direction and Domain purity (§5.1)** → rules 1, 2, 4, 5, 6. So a Domain file naming Shared `Infrastructure` or Communication `Application`/`Infrastructure` is a violation before rules 1–2 can allow it. **Matching (C1P-9 (c), (d)):** a namespace prefix matches only up to a separator (`App\Contexts\SharedX` is not `Shared`); every comparison — inventory, allowlist, `published-language.json` — is lower-cased.

For each collected name N:
1. `app\contexts\communication\…` → allowed.
2. `app\contexts\shared\…` → allowed (A-6 governs Shared's contents).
3. N, or any namespace prefix of N, in the **prohibited inventory** → violation, **even if published**. The inventory, verified against `app/` on 2026-12-10:
   - **the Membership context**: `App\Contexts\Membership` (whole namespace; D-210);
   - **membership-family and user models**: `App\Models\Member`, `App\Models\MemberImportJob`, `App\Models\MembershipApplication`, `App\Models\MembershipFee`, `App\Models\MembershipPayment`, `App\Models\MembershipRenewal`, `App\Models\MembershipType`, `App\Models\ElectionMembership`, `App\Models\CommitteeMemberProjection`, `App\Models\User`, `App\Models\OrganisationUser`, `App\Models\UserOrganisationRole`;
   - **the legacy newsletter** (15 classes): `App\Models\OrganisationNewsletter`, `App\Models\NewsletterRecipient`, `App\Models\NewsletterAuditLog`, `App\Models\NewsletterAttachment`, `App\Services\NewsletterService`, `App\Services\LegacyNewsletterFreeze`, `App\Jobs\SendNewsletterBatchJob`, `App\Jobs\DispatchNewsletterBatchJob`, `App\Mail\OrganisationNewsletterMail`, `App\Events\Newsletter\NewsletterEmailSent`, `App\Events\Newsletter\NewsletterEmailFailed`, `App\Listeners\Newsletter\UpdateNewsletterCounters`, `App\Http\Controllers\Membership\OrganisationNewsletterController`, `App\Http\Controllers\NewsletterUnsubscribeController`, `App\Exceptions\InvalidNewsletterStateException` *(all 27 inventory classes verified to exist in `app/` on 2026-12-10; L2 keeps it so)*.
4. `app\contexts\<other>\…` → allowed **only** in `Communication/Infrastructure/` **and** only if N is in `CONSUMER_ALLOWLIST` **and** in `published-language.json`; otherwise a violation (Domain, Infrastructure, or an unpublished Application class of another context — all rejected). In a Domain file, the Domain-purity rule (§5.1) applies first.
5. any other `app\…` name (the legacy application layer: `App\Models`, `App\Services`, `App\Http`, `App\Traits`, `App\Observers`, `App\Console`, …) → **violation** (default deny; closes most of C0b2R-6). The inventory in 3. gives the precise diagnostic; 5. guarantees nothing outside it slips through.
6. any other name (PHP built-ins, vendor namespaces) → allowed **outside the Domain** by this guard (framework rules for Application belong to A-2); **in the Domain only PHP internal classes, functions and constants** (§5.1).

**`CONSUMER_ALLOWLIST`** (in the test, exact FQCNs) is **empty in C-1**. Machine checks: **L1** every entry is in `published-language.json`; **L3 (C1P-5 (a))** every entry lies under `App\Contexts\<X>\Application\` — published **Infrastructure** types (e.g. Platform's `RoutedOrganisationConnection`, which C-2's routed store will likely need) are refused unless the Principal admits them (**Q-C1-6**); **L4 (C1P-5 (b))** no Governance entry while the constant `GOVERNANCE_ADMISSION = null` — it is set to G-1's decision ID only when G-1 records its published answers, so `AuthorityAnswer` (already published) cannot be admitted early. **Pending admission (documented, not allowlisted):** the eleven Organisation types of ADR §2 item 2 (`MembersOfScopeAsAt`, `MembersOfScopeAnswer`, `MembersOfScopeRefusal`, `MemberOfScope`, `ScopeInterval`, `OrganisationCalendarQuery`, `LocalDateAnswer`, `CalendarRefusal`, `PersonContactQuery`, `ContactAnswer`, `ContactStatus`), admitted in C-2 after their A-3 listing. **This reverses** the statement in Session A's C-0b response (`2026-12-10-pbdigit446-c0b-principal-review-and-response.md` §3) and the D-549 addendum's wording that these types are "today's" allowlist: they are intended, not yet published under A-3 (C1P-5 (c)). **Admission procedure:** (1) the providing context lists the type in `published-language.json` under its own decision (A-3); (2) a Communication slice adds it to `CONSUMER_ALLOWLIST` in the same commit as the adapter that needs it, with a planted case; (3) review. Governance types are admitted only after G-1.

### 5.4 Text rules kept (tables and non-PHP files)
- Tables are text (SQL), so the exact `TABLES` list and both table rules stay, **with PCRE errors failing closed** (`preg_match() === false` or `preg_last_error() !== PREG_NO_ERROR` → violation; C0b2R-5). **N17's setup (C1P-12):** the test sets `pcre.jit=0` and a low `pcre.backtrack_limit` with `ini_set`, uses a pattern and subject chosen to exhaust it, and restores both in `finally`.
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
**Order:** (0) **RED-0 (C1P-3):** run the N-matrix's sources through the **current C-0 guard** (`forbiddenIn`/`otherContextsIn` at `d3c5c0671`) and record which escape today (expected at least C0b2R-1, -2, -6 and N19–N22) — the strongest proof the gap is real; (1) write `tests/Architecture/CommunicationDependencyScanTest.php` with the matrix below against a **stub** `CommunicationDependencyScan` that returns no violations → **RED** (every negative case fails for "not detected"; positives pass vacuously, which the RED record states); (2) implement the scan → **GREEN**; (3) switch `CommunicationBoundaryTest`'s tree test to the scan; keep all 67 planted cases and the 6 methods as regression. **The RED record classifies every existing assertion as kept, remapped (new rule name) or inverted (deliberate tightening, with the reason)** — known inversions (C1P2-4): `use …Organisation\Application\Published\MembersOfScopeAsAt` (test lines **240, 268**) and `…\PersonContactQuery` (**263**) become violations (rule 4: not allowlisted, not in `published-language.json`), and `use …Governance\Application\Organisational\FunctionalAct` (**265**) becomes a violation (**rule 4**: not in `published-language.json`). Those C-0 assertions test `forbiddenIn` only; C-0's `otherContextsIn` already reported Organisation (line 250), so they were "allowed" only for Infrastructure-path code — the inversion is real for Infrastructure. **The new scan takes a virtual path for every snippet**, because the layer decides the verdict — P6 keeps only the non-class `sendNewsletter` string; planted cases that are not valid PHP (e.g. top-level `protected $table = 'members';`) are flagged by the table text rule and as \"unparseable\", which the record states; (4) planted faults against the real tree; (5) regression; (6) evidence; (7) independent review.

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
| N19 | `\App\Contexts\Membership\f()` (qualified function call, no import) | violation (C1P-1) |
| N20 | `\App\Models\User::FOO`, `\App\Models\User::$p` inline | violation (C1P-1) |
| N21 | an interpolated string, a heredoc and a nowdoc containing `App\Models\User` | violation (C1P-1) |
| N22 | `use \App\Models\SomeTrait;` inside a class (`TraitUse`) | violation (C1P-1) |
| N23 | `Carbon\Carbon` in a Domain file | violation (C1P-2) |
| N24 | `App\Contexts\Shared\Infrastructure\Outbox\…` in a Domain file | violation (C1P-2) |
| N25 | a Domain file naming Communication `Application\…`; an Application file naming Communication `Infrastructure\…` | violation (C1P-2) |
| N26 | a file declaring `namespace App\Models;` under Communication; a namespace not matching its path | violation (C1P-7) |
| N27 | a malformed `use` (`use App\Models\;`) | violation "unparseable" |
| N28 | `use App\Contexts\Organisation\Application\Published as P; new P\X();` with `X` allowlisted (fixture) | violation (namespace alias fails closed, C1P-8) |
| N29 | `App\Contexts\SharedX\Y` | violation (prefix ends at a separator, C1P-9 (c)) |
| N30 | `use APP\CONTEXTS\MEMBERSHIP\X;` (upper case) | violation (case-insensitive) |
| N31 | a `.blade.php`, `.inc` or `.md` file under Communication containing `<?php` | violation: "PHP outside a `.php` file" (rule 0, C1P2-3) |
| N32 | a Domain file naming a class that exists nowhere (`\Nope\Missing`) | violation: unresolvable (C1P2-1) |
| N33 | `\Illuminate\Support\collect()` (a vendor function) in a Domain file | violation (C1P2-1) |
| P1 | Communication's own classes, grouped, aliased | allowed |
| P2 | `App\Contexts\Shared\Domain\ValueObjects\TenantId` (incl. `as T`) | allowed |
| P3 | PHP built-ins (`\DateTimeImmutable`, `\InvalidArgumentException`, enums) | allowed |
| P4 | a fixture: allowlisted **and** listed published class in Infrastructure, plain and aliased (C0b2R-4) | allowed |
| P5 | `newsletter_series_id` column; `communication_newsletter_deliveries` table; class `NewsletterIssue` in Communication | allowed |
| P6 | `FunctionalAct::sendNewsletter` as a **string or method name** | allowed (not a class reference) |
| P7 | a fixture allowlist entry written in different case from `published-language.json` | allowed (lower-cased comparison, C1P-9 (d)) |
| P8 | `\DateTimeImmutable`, a backed enum, `\JsonSerializable` in a Domain file | allowed (internal) |
| P9 | `\sprintf()`, `use function sprintf;`, `\count()`, `\PHP_EOL`, `\PHP_INT_MAX` in a Domain file | allowed (internal function or constant, C1P2-1) |
| L1 | every `CONSUMER_ALLOWLIST` entry is in `published-language.json` | holds (vacuous today; planted fixture proves it fails) |
| L2 | every inventory class exists in `app/` (the list is grounded) | holds |
| L3 | every entry under `App\Contexts\<X>\Application\` | holds; a fixture Platform Infrastructure entry fails |
| L4 | no Governance entry while `GOVERNANCE_ADMISSION = null` | holds; a fixture `AuthorityAnswer` entry fails |
**Untested by design:** names built at runtime; reflection; `eval`; class names in comments (no longer flagged, §5.2).

## 8. C-1b: the Communication domain foundation

### 8.1 Files (Domain only, `app/Contexts/Communication/Domain/Newsletter/`)
`Series`, `SeriesRef`, `Issue`, `IssueId`, `SendCommandKey` (the send command's idempotency key, S7P-13), `DeliveryKey` (issueId, personRef — the key passed to the mail port, S-7 §4), `SendSnapshot`, `Recipient`, `PersonRef` (Communication's own value for an organisation's person reference — the ubiquitous term of S-7 and M-TDD-01; validated against the **format of Organisation's published person references**, verified at C-1b's RED, not an `@` heuristic), `AnswerEvidence`, `Delivery`, `DeliveryState` (enum), `ExclusionReason` (enum), `ProviderOutcome` (enum: `NotReceived`, `Accepted`, `Rejected`, `Pending`, `Indeterminate`), `AttemptToken`, `InvalidNewsletterValue`, `NewsletterTransitionRefused`. `TenantId` from Shared. Each is in scope because S-7 §4 Domain names it or its invariant needs it; nothing else is added. **Time and tokens enter as arguments** (`now`, `startedAt`, `lease`, `bound`, `AttemptToken`) — the domain never reads a clock (C1P-11).

### 8.2 TDD
Per behaviour: RED (the test fails because the behaviour is missing — a missing class counts only when the test asserts behaviour, never existence), minimum GREEN, refactor, regression. Tests in `tests/Unit/Contexts/Communication/Domain/Newsletter/` (`SeriesTest`, `IssueTest`, `SendSnapshotTest`, `DeliveryTest`, `TenantIsolationTest`), no database, no Laravel.

### 8.3 Invariants and their tests
| # | Invariant (source) | Test |
|---|---|---|
| D-1 | A `Series` belongs to one organisation (`TenantId`); a closed series refuses new drafts and sends (S-7 §4 `CloseSeries`). **Not decided in C-1b:** what closing does to already `queued` deliveries; designation withdrawal is Application/G-1 (Q-13) (C1P-10) | `SeriesTest` |
| D-2 | Opt-out per series by `PersonRef`; re-subscribe allowed; idempotent (Q-7) | `SeriesTest` |
| D-3 | `Issue`: non-empty subject; **plain-text** body (Q-9); editable only as draft; **sent once** (S-7 §4) | `IssueTest` |
| D-4 | Repeat semantics (S7P-13): the same `SendCommandKey` returns the existing send; a different send of a sent issue is refused | `IssueTest` |
| D-5 | `SendSnapshot` is immutable; holds τ (epoch µs), d (`Y-m-d`), recipients `{PersonRef, inclusion basis}` unique per person, and `AnswerEvidence` for K-4, K-5, K-7 (§8.4); **no address**: the snapshot has no address field and `PersonRef` accepts only the published person-reference format (ADR §2 item 6; AC-5) | `SendSnapshotTest` |
| D-6 | An empty recipient set is a **complete** snapshot (zero deliveries), never a failure (S-7 §4) | `SendSnapshotTest` |
| D-7 | `Delivery` per (issue, recipient): states `queued`, `handed-to-provider`, `accepted`, `rejected`, `failed`, `excluded(reason)`, `outcome-unknown` (M-TDD-01 :185 + Q-15) | `DeliveryTest` |
| D-8 | Claim only from `queued`, or `failed` below the bound, with no open attempt; a second claim is refused (S7R23-1, S7R23-5) | `DeliveryTest` |
| D-9 | At claim, an opted-out recipient → `excluded(opted-out)` and the attempt cleared (§4.3; the linearisation itself is C-4's PostgreSQL test) | `DeliveryTest` |
| D-10 | A result applies only with the matching `AttemptToken` (compare-and-set); a stale token changes nothing (S7R24-4) | `DeliveryTest` |
| D-11 | Mapping: `NotReceived` → `failed` (`attempts`+1); `Accepted` → `accepted`; `Rejected` → `rejected`; `Pending` → `handed-to-provider`; `Indeterminate` → `outcome-unknown`, **never `failed`** (S7R23-2) | `DeliveryTest` |
| D-12 | `handed-to-provider` is never recorded without a provider outcome (S-7 §4.4) | `DeliveryTest` |
| D-13 | Sweep: an open attempt older than the lease → `outcome-unknown` (token kept); `outcome-unknown` is never claimable; **a late outcome with the matching token supersedes it, each case tested (C1P-4):** `Accepted` → `accepted`, `Rejected` → `rejected`, `NotReceived` → `failed` (retryable), `Pending` → `handed-to-provider`, `Indeterminate` → stays `outcome-unknown` (S7R23-3) | `DeliveryTest` |
| D-18 | **Contact outcomes (C1P-4; S-7 §4 `DeliverPending` (2), S7R24-3/4):** with the matching token, `no-contact` → `excluded(no-contact)`, `unknown-person` → `excluded(unknown-person)`, `unavailable` → attempt cleared, state unchanged; a stale token writes nothing | `DeliveryTest` |
| D-14 | Tokens cleared for `failed`, `accepted`, `rejected`, `handed-to-provider`; kept only for `outcome-unknown` (S7R24-3) | `DeliveryTest` |
| D-15 | `accepted` and `rejected` are terminal; a failure is never `accepted`; `handed-to-provider` terminal in R1 (S7R24-5) | `DeliveryTest` |
| D-16 | Tenant isolation: an issue of organisation A cannot be added to a series of B; a delivery of A's issue cannot be built for B (CLAUDE.md Rule 9) — two `TenantId`s | `TenantIsolationTest` |
| D-17 | Domain exceptions carry no personal data (no `PersonRef` value in messages) (S-7 §9) | each test file |
**Link to C-3 (C1P-11):** C-3's store either applies every change through the `Delivery` transitions, or proves its single-statement SQL claim and compare-and-set equivalent against the **same case table** (D-8 … D-18) in a PostgreSQL test.

### 8.4 `AnswerEvidence` (C1P-6)
`AnswerEvidence(source, label, ?rule, ?closedThrough, closedThroughUnit)`: `rule` carries K-7's rule (S-7 §4: source, label, rule); `closedThrough` is **nullable** (Governance's `AuthorityAnswer::closedThrough` is `?int`; K-4's is `int`) with its unit named by the providing answer. **The K-5 and K-7 slots are provisional** until C-2 maps G-1's published answers; C-2 may change their shape without reopening C-1b's other invariants.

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
| C-1a | `app/Contexts/Communication/README.md` (modify) | its pointer to where the lists live, if they move to the support class (C1P-12) |
| C-1a | `docs/publicdigit/communication/evidence/<date>-pbdigit446-c1a/` (new) | evidence |
| C-1b | `app/Contexts/Communication/Domain/Newsletter/*.php` (the 17 files of §8.1) | the domain |
| C-1b | `tests/Unit/Contexts/Communication/Domain/Newsletter/*Test.php` (5 files) | the invariants |
| C-1b | `developer_guide/communication/03_c1b_domain.md` (new), `00_index.md` | guide |
| C-1b | `docs/publicdigit/communication/evidence/<date>-pbdigit446-c1b/` (new) | evidence |
| both | the register, PBDIGIT-446, this plan, `.claude/CONTEXT-publicdigit.md`, the session log | records |
**Nothing else.** In particular: no `published-language.json`, no `bounded-contexts.yaml`, no `config/`, `routes/`, `database/`, Governance or Organisation file. If one becomes necessary: stop (§13).

**The guide correction (Q-C1-4) is made in C-1a's commit**, where the allowlist becomes enforced: guide 01 then states that C-0 did **not** enforce the published-contract allowlist and that C-1a does (C1P-12).

## 11. Acceptance criteria
**C-1a:**
| # | Criterion | Evidence |
|---|---|---|
| A1 | Every N-case flagged, every P-case allowed, L1–L4 hold | `CommunicationDependencyScanTest` output; RED and GREEN records |
| A2 | C0b2R-1 … 5 each closed by its named test; C0b2R-6 residue documented | matrix §6 against test names |
| A3 | All 67 earlier planted cases still flagged | mapping table in the RED record |
| A4 | Planted faults against the real tree (Domain, Application, Infrastructure, `.md`, `.sql`) flagged; controls allowed; tree clean after | fault files with sources and HEAD |
| A5 | Parse and PCRE errors are violations | N16, N17 |
| A6 | No new Architecture failure, compared **by test name** with the baseline; context map OK; knowledge-lint OK | name diff; outputs |
| A7 | The guide no longer states anything the guard does not do | review |

**C-1b:**
| # | Criterion | Evidence |
|---|---|---|
| B1 | D-1 … D-18 each proven by a behavioural test | test output; matrix |
| B2 | The domain references only Communication Domain, Shared Domain (A-6) and PHP internal classes — **enforced by the C-1a Domain rule** (N23–N25) | guard output |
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
**Plan approval is not an implementation GO.** Sequence: independent read-only review of this plan → the Principal's decision on the plan and Q-C1-1 … 6 → **GO for C-1a** → C-1a review and acceptance → **GO for C-1b** → C-1b review and acceptance. No push; no cleanup.

| # | Question | Recommendation |
|---|---|---|
| **Q-C1-1** | Name resolution: php-parser `NameResolver` (the repository's established mechanism, built on PHP's tokenizer) or a hand-written `token_get_all` resolver. **D-549's wording ("PHP's tokenizer") needs the Principal's ruling**; php-parser's lexer is built on `PhpToken::tokenize()` | **php-parser** (§2.4) |
| **Q-C1-2** | The consumer allowlist is checked against `published-language.json` (A-3) rather than kept as an independent list of "published" types | **yes** — A-3 stays the single authority (§5.3) |
| **Q-C1-3** | A new `CommunicationDependencyScan` rather than extending `MembershipSourceScan` | **new class**, to leave other contexts' guards untouched; a later shared extraction is a separate, reviewed refactoring |
| **Q-C1-4** | The guide correction (the allowlist is a C-1 obligation) is made in C-1a's commit, where the allowlist becomes enforced | **yes** — no separate documentation change to closed C-0 |
| **Q-C1-5** | `SendSnapshot` records other contexts' answers only as Communication-owned `AnswerEvidence` (source, label, `rule`, nullable `closedThrough` and its unit — §8.4), with no K-7 predicate in C-1b | **yes** (S7R2-2; ADR §2) |
| **Q-C1-6** | May Communication consume **published Platform Infrastructure** types (`RoutedOrganisationConnection`, `NotTheRoutedOrganisation`) — every routed store in the repository uses them — or only Application contracts? C-1 admits none (L3) | **decide before C-2**; recommendation: admit these two exactly, by name, when C-2's store needs them |

**Assumptions:** the 15 legacy-newsletter classes and 12 models are the complete inventory today (L2 re-verifies); `TenantId` stays in Shared's A-6 list; the retry bound and lease are constructor parameters of the domain (their values are set in C-3).

## 15. Risks
| Risk | Mitigation |
|---|---|
| The parser-based guard rejects legitimate future code | positive controls P1–P8; the admission procedure; fail-closed cases documented |
| Inverting existing positive assertions looks like a regression | the RED record classifies every assertion (C1P-3) |
| `AnswerEvidence` diverges from G-1's shapes | K-5/K-7 slots provisional (§8.4) |
| Domain rules and C-3's SQL drift apart | the C-3 link (§8.3) |
| Default deny blocks a needed published Infrastructure type | Q-C1-6 before C-2 |
| A php-parser version change alters resolution | locked v5.9.0; the matrix runs on every change |

## 16. Next actions
1. The Principal's decision on the plan and Q-C1-1 … Q-C1-6. 3. GO for C-1a. 4. C-1a review and acceptance. 5. GO for C-1b.

## 17. Progress
- [x] Sources inspected (§1); canonical discovery (§2.3, §2.4); classifier R2 (§9)
- [x] Rev 1 written
- [x] Independent read-only review of Rev 1: ACCEPT WITH CONDITIONS (C1P-1 … 12)
- [x] Rev 2
- [x] Short re-check of Rev 2: VERIFIED WITH OBSERVATIONS (C1P2-1 … 6)
- [x] Rev 2.1
- [ ] The Principal's decision (plan; Q-C1-1 … 6)
- [ ] C-1a GO · implementation · review · acceptance
- [ ] C-1b GO · implementation · review · acceptance

## 18. Traceability
D-548 · D-549 (+ addendum) · D-550 · S-7 plan Rev 2.4.1 §4, §4.2–§4.4, §8, §9, §10 · ADR_20261210_1200 · M-TDD-01 rev 4 :185 · S7R2-2, S7P-13, S7R23-1/2/3/5, S7R24-3/4/5 · C0b2R-1 … 6 · A-1/A-2/A-3/A-6 · ES-005.4 · EP-01, EP-03, EKS-77 · PBDIGIT-446, PBDIGIT-406, PBDIGIT-444, PBDIGIT-398.

## 19. Traceability of the review of Rev 1 (C1P-1 … C1P-12)
| Id | Rev 2 |
|---|---|
| C1P-1 | §5.2: every resolved `Node\Name`, three stated exceptions; strings incl. interpolated and heredoc; N19–N22 |
| C1P-2 | §5.1: Domain purity (internal classes only) and layer direction enforced; N23–N25; B2 restated |
| C1P-3 | §7 step (0) RED-0 against the C-0 guard; every existing assertion kept / remapped / inverted, inversions named |
| C1P-4 | D-18 contact outcomes; D-13 each late outcome stated and tested |
| C1P-5 | L3 Application-only; L4 Governance machine-gated; Q-C1-6 Platform; pending-admission list; the reversal stated |
| C1P-6 | §8.4 `AnswerEvidence` with `rule`, nullable `closedThrough` and its unit; K-5/K-7 slots provisional |
| C1P-7 | §5.3 rule 0 namespace declaration; N26 |
| C1P-8 | §5.2 whole-namespace imports simplified; N28 |
| C1P-9 | §5.2 comments, non-`.php` files with `<?php`; §5.3 separator and lower-case matching; N29–N31, P7 |
| C1P-10 | `PersonRef`, `SendCommandKey`, `DeliveryKey`; D-1 cited correctly, closed-series effect undecided |
| C1P-11 | time and tokens as arguments; the C-3 link |
| C1P-12 | README in the allowlist; §10 reworded; §15 Risks, §16 Next actions; N17 setup; `MembershipSourceScan` description corrected |

## 20. Traceability of the re-check of Rev 2 (C1P2-1 … C1P2-6)
| Id | Rev 2.1 |
|---|---|
| C1P2-1 (medium) | §5.1: internal names by kind, no autoloading; unresolvable fails closed; P9, N32, N33 |
| C1P2-2 | §5.3: explicit order — rule 0 → inventory → layer direction and Domain purity → rules 1, 2, 4, 5, 6 |
| C1P2-3 | rule 0 for `.php` files; any non-`.php` file with `<?php` refused; N31 asserts that violation |
| C1P2-4 | inversions at lines 240, 263, 265, 268; rule 4 (not L4) for `FunctionalAct`; C-0 split and the virtual path stated |
| C1P2-5 | §4 and Q-C1-5 aligned on §8.4's shape |
| C1P2-6 | A1 says L1–L4; matrix and question tables reordered |

