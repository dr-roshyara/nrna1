# PBDIGIT-446 C-1: the name-resolving Communication guard (C-1a) and the Communication domain foundation (C-1b) — EP-01 plan, Rev 2.4.20

- **Status:** **Rev 2.4.20 (2026-12-13): plan review of Rev 2.4.19 ACCEPT WITH CONDITIONS (R2419-1 … 7), applied editorially (§35.16). C-1a-g plan READY for the Principal's separate implementation GO (D-558 (2), D-559 (2)); C-1a not accepted.** Previously: **D-559 (2026-12-13): Rev 2.4.18 plan review REVISE (R2418-1 … 5) → F2/F4 refused in the whole Domain; Rev 2.4.19 (§35.15) for a fresh independent plan review; implementation needs a separate GO; C-1a not accepted.** Previously: **D-558 (2026-12-13): Rev 2.4.17 plan review REVISE (R2417-1 … 7) → D-557 (1) widened (F10 (k″) forms F1–F4, property hooks); Rev 2.4.18 (§35.14) for a fresh independent plan review; implementation needs a separate GO; C-1a not accepted.** Previously: **D-557 (2026-12-13): C1afR-1 (a) — F10 (k″); GO for C-1a-g after the independent review of Rev 2.4.17 (§35.13); C-1a not accepted.** Previously: **D-556 (2026-12-12): Q-C1-19 (a); C-1a-f GO → implemented test-first (`34ab47b24`, `17760b5f6`; scan 755, boundary 73); fresh review ACCEPT WITH CONDITIONS — C1afR-1: `parent::`/`self::`/`static::__construct` inside a Domain trait/closure/arrow fn still open (claims corrected `825ad2dba`); awaiting the Principal: C1afR-1 (a)/(b) and C-1a acceptance.** Previously: **D-555 (2026-12-12): C1arR-1 CLOSE (F10 (k), all four routes), I1 and I2 NARROWED, P1/P2 recorded permanently; C-1a acceptance WITHHELD. Rev 2.4.15 (§35) proposes the follow-up slice C-1a-f; independent review ACCEPT WITH CONDITIONS (R2415-1 … 9) applied as Rev 2.4.16 (§35.12). Awaiting the Principal: Q-C1-19 (trait/closure variant: (a) refuse `X::__construct` to S_k, recommended; (b) limit) and the separate GO for C-1a-f; no implementation GO.** Previously: **D-554 (2026-12-12): Q-C1-14 … Q-C1-18 RULED (a) — the F10 (j) restriction is intentional and applies to the Domain's own methods too; callable arrays follow PHP's key normalisation (CE-18 tests the resulting semantics); stated limits remain limits. GO granted for C-1a-r (base `8700caeff`); C-1a not yet accepted.** Previously: **PROPOSED, Rev 2.4.14 — C-1a revision after D-553 (C-1a NOT ACCEPTED YET). Rev 2.4.12 reviewed (REVISE, R2412-1 … 8) → Rev 2.4.13 (§34.8) → focused re-check ACCEPT WITH CONDITIONS (R2413-1 … 4) → applied editorially in Rev 2.4.14 (§34.9). Ready for the Principal's rulings Q-C1-14 … Q-C1-18, then a separate GO for C-1a-r.** C-1a was implemented under GO-1 (D-552) on `communication/pbdigit446-c1a` (`eb6980f99`, `b785caa3c`, `9892e0a48`, `8700caeff`); its independent review left callable-execution routes open (C1aR-2, C1aR-3, C1aR2-1) and found two plan contradictions. **Rev 2.4.12 (§34) proposed the amendment; after review and re-check it awaits the Principal's rulings Q-C1-14 … Q-C1-18 and a separate GO for the revision slice (C-1a-r).** No implementation is authorised by this revision. *(Rev 2.4.11 status, kept for the record:* **PROPOSED, Rev 2.4.11 — architectural questions RULED by D-551 (Q-C1-10 (i) 129; Q-C1-11 (a); Q-C1-12 (a); Q-C1-13 (b): `%e`/`%E` refused). Awaiting the separate C-1a implementation GO** (GO request: `docs/publicdigit/architecture/reviews/2026-12-11-newsletter-r1-go-requests.md`). Earlier: Rev 2.4.10 (the Principal's review of the decision package, PR6-5/PR6-6, §33): the exact case-sensitive `sprintf` conversion set and **Q-C1-13 (`%e`/`%E`)**; runtime locale check **L8**; **no public `array`/`iterable` input in the Domain (D-20)**. Earlier: Final focused review of Rev 2.4.8: ACCEPT WITH CONDITIONS (FC1-1 … 9) → applied (§32); FC1-1 (callable references bypassing argument conditions) is a genuine purity bypass, admitted by the freeze's exception process. The Principal's reviewer's final review (2026-12-11): architecture supported; **recommends** Q-C1-1 … Q-C1-10 as proposed and **Q-C1-11 (a)**; asks for the purity of `iterator_to_array()` and of locale- and encoding-dependent functions to be examined, and for C-1b's temporal representations to be required and tested → applied here (§31; Q-C1-12; D-20). **These are recommendations for the Principal's decision round, not recorded decisions. No implementation GO. Planning only. Implementation, when authorised, is strict TDD first: a recorded failing behavioural test before any production code (§7).***)*
- **Story:** PBDIGIT-446 (epic PBDIGIT-406). **Owner:** Session A.
- **Engineering briefing: skipped — EKS-85 suspended for Session A (EKS-127 / G-3 decision record §12)**
- **Commissioned by:** the Principal's reviewer's "Principal review: PBDIGIT-446 C-0 merge and the next step — C-1 plan" (2026-12-10), forwarded by the Principal: *"If you agree, follow the prompts."* Agreed in full, with three verified corrections of fact (§2.3) and one design choice that differs from the instruction's wording (§2.4, Q-C1-1).
- **Branch for planning:** `election-flow-updated` at `3f0ba6773` (C-0 merged as `d3c5c0671`, D-550).

## 0. Revision history
| Rev | Date | Change |
|---|---|---|
| 2.4.20 | 2026-12-13 | Plan review of Rev 2.4.19 ACCEPT WITH CONDITIONS (R2419-1 … 7) applied (§35.16): F4 literal scope + fail-closed computed key (K-36), limit L-e; exact message grammar and row sources; FK-7/8/12 and AC restated; residuals; L-d precise; K″C-13 dropped |
| 2.4.19 | 2026-12-13 | Plan review of Rev 2.4.18 REVISE (R2418-1 … 5) → D-559: §35.15 — F2/F4 in every Domain position; F4 via `callableItems()`; K″C-7 fixed and `php -l` required; FK-6a/6b, FK-11, FK-12; rows K-29 … K-35, control K″C-14; limit L-d; status entry location |
| 2.4.18 | 2026-12-13 | Plan review of Rev 2.4.17 REVISE (R2417-1 … 7) → D-558: §35.14 widens F10 (k″) to instance calls, `new parent|self|static`, `__construct` callables and trait property hooks; function-like stack; message format; PHP version boundary verified (PBDIGIT-452 opened); rows K-19 … K-28, controls K″C-6 … 13, faults FK-7 … 10 |
| 2.4.17 | 2026-12-13 | D-557: §35.13 — follow-up C-1a-g: F10 (k″) refuses `parent|self|static::__construct(…)` whose nearest enclosing function is a closure, arrow function or trait method; rows K-10 … K-18, controls K″C-1 … 5, faults FK-4 … 6 |
| 2.4.16 | 2026-12-12 | Independent review of Rev 2.4.15: ACCEPT WITH CONDITIONS (R2415-1 … 9) applied (§35.12): I2-6 made a genuine RED (`probe_global`), K-P self-contained, rows/faults for every alias source (FA-3/FA-4), fail-closed non-literal `aliases`, Q-C1-19 (trait/closure `\IteratorIterator::__construct` variant; F10 (k′) proposed), predicate scoped to `callableShapedData()` with the F11 (6) sentinel, `findFile()` notes, I1 `::` for every first element (I1-8), lower-case K-9, risk tier R2 restated |
| 2.4.15 | 2026-12-12 | After C-1a-r and its review (ACCEPT WITH CONDITIONS) and D-555: follow-up slice C-1a-f (§35) — F10 (k) refuses Domain classes extending `IteratorIterator` or its internal descendants (four routes); I1 narrowed to `::` method parts outside callable positions; I2 narrowed to resolvable names; P1/P2 wording; limits L-b, L-c; test matrix, faults, allowlist, acceptance criteria |
| 2.4.14 | 2026-12-12 | Focused re-check of Rev 2.4.13: ACCEPT WITH CONDITIONS (R2413-1 … 4), applied editorially (§34.9): L9 (ii) admits `?string`/unions, pinned hits named; L9 (iii) = the F10 (j) serialisation names; the bool/float-key relaxation declared (Q-C1-16), constant-expression keys stay F7; status names Q-C1-18; Q-C1-15 states its C1aR-5 / plain-argument tightening |
| 2.4.13 | 2026-12-12 | Independent review of Rev 2.4.12 (REVISE; §34.8): **R2412-1** SPL `unserialize` (F10 (d) + F10 (j) additions, CE-16); **R2412-2** `IteratorIterator`'s class-name argument (F10 (h′), CE-17); L9 redefined as a computed, pinned predicate (R2412-3); §34.3/§34.4 made precise (R2412-4/-5; §34.4 is defence in depth with a stated limit); residual limits completed (R2412-6); case names and formats aligned with the branch (R2412-7); §34.7 one recorded RED per behaviour, more faults, a declaration control (R2412-8); Q-C1-14 (a) explicit; new Q-C1-18 |
| 2.4.12 | 2026-12-12 | **D-553 (C-1a not accepted yet):** §34 — C1aR-2 (F10 (d) by ancestry + `Fiber`; new F10 (j) closure/sort method names; L9 Reflection inventory), C1aR-3 (class part of a callable in a callable position must resolve to an allowed class; `[$var, 'm']` refused there), C1aR2-1 (callable-shaped arrays with a duplicate key, spread or interpolated item), rule 0 for PHP outside the three layers (C1aR-4, implemented) and keyed callable arrays (C1aR-1, implemented) recorded; **corrections:** P9/F-P1 use a literal format (F10 (i) stands); N33/F-N4 name the real vendor function `Illuminate\Support\php_binary` (the non-existent `collect` stays as an unresolvable case). Q-C1-14 … Q-C1-17 |
| 2.4.11 | 2026-12-11 | **D-551 recorded:** Q-C1-10 … Q-C1-13 ruled; **Q-C1-13 (b) — `%e`/`%E` refused**: F10 (i) conversion set, L8's admitted set (`F`, `h`, `H`), CE-12 and the freeze clause made unconditional |
| 2.4.10 | 2026-12-11 | The Principal's review of the decision package (§33): `sprintf` conversions as an exact case-sensitive set, unknown conversions refused, `e`/`E` admitted **only under Q-C1-13 (a)** (probe under `C`, `de_DE.UTF-8`, `de_DE.ISO-8859-1`); L8 runtime locale check; D-20: no public `array`/`iterable` parameter or property in the Domain — collections enter as typed variadics |
| 2.4.9 | 2026-12-11 | Final review of Rev 2.4.8 (FC1-1 … 9, §32): callable references to argument-conditioned functions refused; sort-flag argument rule; the `sprintf` grammar and conversion set; `mb_*` `'UTF-8'` literal by `encoding` parameter (L7); D-20 made testable and its claim narrowed; the stated-limits paragraph rewritten; indirect-execution limit; stale cross-references; CE-12 extended |
| 2.4.8 | 2026-12-11 | The Principal's reviewer's final review (§31): **Q-C1-12 — the purity examination, verified by probe:** `iterator_to_array` runs user iterator code; `ctype_*` depend on the `LC_CTYPE` locale; `mb_*` depend on the default encoding; `sprintf('%f')` depends on `LC_NUMERIC` → recommended (a): remove `iterator_to_array` and the 8 `ctype_*` functions (**129**), require an explicit literal encoding for `mb_*`, refuse locale-dependent `sprintf`/`vsprintf` conversions and non-literal formats, refuse `SORT_LOCALE_STRING`; **D-20** C-1b temporal representations and no untyped/`mixed`/`object`/`iterable` escape hatches, tested |
| 2.4.7 | 2026-12-10 | Re-check of Rev 2.4.6 (RC-1 … RC-5; §30): a callable reference to an allowlisted **higher-order** function refused; argument unpacking at or before a callable position refused; a literal `null` allowed there; freeze wording; Q-C1-9 wording |
| 2.4.6 | 2026-12-10 | Focused review of Rev 2.4.5 (C1P245-1 … 9; §29): P3/P8 no longer allow date classes in the Domain; **callable positions of allowlisted functions accept only closures, arrow functions, first-class callables or classified literals** (CE-10); `Closure::fromCallable` and callback-taking SPL classes refused; Q-C1-11 (a) stated as "bans naming, not holding"; the freeze conditional on Q-C1-11; F9 covers every call form; `is_subclass_of` dropped, `is_a`/`get_class` conditions — **138 functions**; stale text |
| 2.4.5 | 2026-12-10 | The Principal's review of Rev 2.4.4 (C1-1 … C1-6; §28): the scope freeze names the actual frozen specification; **139** functions (verified), Appendix B (extension, first PHP version); **the date rule made consistent — no date class at all in the Domain** (Q-C1-11), F-P6 changed and the change recorded; combined-enforcement tests CE-1 … CE-9; C-1b's date invariant aligned |
| 2.4.4 | 2026-12-10 | Re-check of Rev 2.4.3 (CHK-1 … 6, §27): F-N24 retargeted to the `gmdate`/`gmmktime` conditions; `mb_trim` removed (PHP 8.4+; the floor is `^8.3`); L6 row; labels; the full order of evaluation; hidden-state limits |
| 2.4.3 | 2026-12-10 | Focused review of Rev 2.4.2 (REVISE; C1P242-1 … 10; §26): **F10 becomes fail-closed — an exact Domain function allowlist (Q-C1-10)**; date construction closed (`*_from_format`, instance `createFromFormat`, `extends DateTime*`); language constructs refused (shell backtick, `exit`, `echo`, `print`, inline HTML, superglobals); callable references to refused or conditional functions refused; F11 (6) narrowed to class-shaped callables in argument position; the order F1 → F7 → F8 → F10 → F11 → §5.3; limits stated; Q-C1-9 row split |
| 2.4.2 | 2026-12-10 | The Principal's review of Rev 2.4.1 (conditional acceptance; §25): F8 list approved; **Q-C1-9 accepted — F10, the exact Domain denylist** (clock, sleep, environment, filesystem, process, external side effects; date construction and conditional date functions; named arguments and unpacking fail closed); **F11, the callable policy** (closures, first-class callables, callable arrays and strings); scope freeze; capability traceability moved to PBDIGIT-446 |
| 2.4.1 | 2026-12-10 | Focused review of Rev 2.4 (C1P24-1 … 7, §24): F7 structural (every non-`Name` call form); literal string callables classified (F9); `eval`/`include` forbidden (F1 (v)); F8 extended to classes and stated as an extension gate, not a purity gate, with an optional clock/I-O/process denylist (Q-C1-9); fixtures in a temporary root with unique names; §8.1, D-1, D-5 restated as ruled, D-19 `PersonRef` opaque; consistency |
| 2.4 | 2026-12-10 | The Principal's review of Rev 2.3 (REVISE; §23): named function declarations at any nesting level; literal `define` callables and fail-closed dynamic invocation in the Domain; four function origins with unknown origin denied and canonical path tests; Domain runtime policy = an approved extension list; Q-C1-7 and Q-C1-8 recorded as the Principal's rulings, with the format condition for a later check; the ADR question answered (§14.1); §16/§17 corrected |
| 2.3 | 2026-12-10 | Review of Rev 2.2 (C1P22-1 … 9, §22): **Q-C1-8's evidence corrected and completed** (the format is stated in the approved S-3 design and enforced by Identity's published-port type; Membership's published `PersonRef` and D-225 weigh the other way); functions and constants decided only by F1–F6; F-N2 isolated; `\true` exempt; `define` detection; limits for `user` constants and polyfills; §4 aligned with D-1; A1 names the F cases |
| 2.2 | 2026-12-10 | The Principal's review of Rev 2.1 (REVISE; §21): PHP's real function/constant lookup in the Domain rule, verified by probe; namespace-level function and constant declarations forbidden; global user functions from `app/` refused in every layer; the exact file-path predicate (`.blade.php` explicitly forbidden); closing a series — the sources define no effect, deferred (Q-C1-7); `PersonRef` format — no approved source defines it, returned (Q-C1-8); the recorded-RED rule; the reviewer's Q-C1-1 … 6 rulings recorded; Q-C1-6 out of C-1's approval |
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
- **Operational `Series` ≠ designation.** The domain's `Series` holds `seriesRef`, its organisation (no open/closed state in C-1b — D-1, Q-C1-7), and opt-outs. It never creates, checks or changes a designation (Q-13 (b)).

## 5. Hexagonal design and the guard specification (C-1a)

### 5.1 Dependency rules the guard enforces (from S-7 §4.2; ADR §2)
| Layer of the Communication file | May reference |
|---|---|
| Domain | Communication's own names; Shared (A-6 list); PHP built-ins |
| Application | the above; Communication's own ports |
| Infrastructure | the above; **another context's name only if it is in Communication's consumer allowlist AND in `published-language.json`** |
| any file, any layer | never a prohibited name (§5.3) and never a forbidden table (§5.4) |
**Domain purity and direction (C1P-2), enforced by the guard, not only by the A-1/A-2 ratchet** (A-1 catches only `Illuminate\`, `Laravel\`, `App\Models\`): a Domain file may name **only** Communication `Domain` classes, Shared **`Domain`** classes in the A-6 list, and PHP's **internal names** — decided **by name kind, without autoloading** (C1P2-1): a class-like name is internal only if `class_exists`/`interface_exists`/`trait_exists`/`enum_exists($n, false)` is true (internal classes are always loaded) **and** `ReflectionClass::isInternal()`; a function name only if `function_exists($n)` and `ReflectionFunction::isInternal()`; a constant only if it is in `get_defined_constants(true)` outside the `user` group. **A name that resolves to none of these is a violation in a Domain file** (unresolvable fails closed; e.g. a not-yet-written class must be in Communication's own namespace, rule 1); any vendor name (`Carbon\…`, `Ramsey\…`) and Shared `Infrastructure`/`Application` are violations. **Direction inside Communication:** Domain → own Domain only; Application → own Domain and Application (ports); Infrastructure → any own layer. Facades and Eloquent in Application stay with A-2.

### 5.1a Functions and constants: PHP's real lookup (PR-A; verified by probe, php-parser 5.9.0, PHP 8.5)
**What the probe established** (a Communication-Domain-namespace snippet run through `NameResolver` after `vendor/autoload.php`):
- an **unqualified** call or constant (`sprintf()`, `collect()`, `own()`, `PHP_EOL`, `true`) stays a plain `Name`; `NameResolver` only attaches a `namespacedName` candidate (`…\Newsletter\sprintf`). It does **not** decide which one PHP will call;
- an **imported** (`use function …\collect as c2;`, `use const App\Models\FOO;`) or **fully qualified** (`\strlen`, `\PHP_INT_MAX`) name becomes `FullyQualified`;
- `function_exists('sprintf')`/`('strlen')` → internal; `function_exists('collect')` → **user** (a vendor helper); `PHP_EOL`, `PHP_INT_MAX` are in the `Core` group of `get_defined_constants(true)`;
- the test bootstrap `vendor/autoload.php` already loads composer's `autoload.files` (vendor helpers and the four `app/Helpers/*.php` files), so their global functions exist during the scan. The guard **executes nothing further** and **never autoloads a class** (§5.1).

**PHP's runtime rule:** in namespace N, an unqualified function `f` calls `N\f` if that function is defined at call time, otherwise the global `\f`; constants likewise (`N\C`, else `\C`). `NameResolver` cannot know which; the guard therefore classifies **both candidates statically**:

| # | Reference | Rule | Verdict in a **Domain** file | Elsewhere in Communication |
|---|---|---|---|---|
| F1 | (i) **every named `Stmt\Function_` declaration anywhere in the AST, at any nesting level** (e.g. inside `if`, `switch`, `try`, another function); anonymous `Expr\Closure` and `Expr\ArrowFunction` are **not** declarations and are not flagged (finding 1); (ii) a `Stmt\Const_` statement; (iii) a call to **`define`** — matched on the unqualified **or** resolved name, case-insensitively (`define(…)`, `DEFINE(…)`, `\define(…)`, `use function define as d; d(…)`, `define(...)` first-class callable); (iv) **any string literal equal, case-insensitively and with an optional leading `\`, to `define`** — this catches `call_user_func('define', …)`, `call_user_func_array('\define', …)`, `array_map('DEFINE', …)` and any other literal callable form (finding 2); **(v) any `Expr\Eval_` or `Expr\Include_` (`include`, `include_once`, `require`, `require_once`) anywhere** — Communication has no use for them, and an `eval` string or an included file could declare functions or constants the scan cannot see (C1P24-2); all checked before F2, anywhere under Communication. **Effect of (iv) on legitimate code (C1P24-7):** a data value that is exactly the string `define` (e.g. a `match` arm `'define' => …`) is refused — rare, fail closed, rename the value | Communication declares no free functions or constants (classes only) | violation | violation |
| F2 | unqualified `f()` in namespace N | if `function_exists("N\\f")` → **user function shadowing** → violation; else classify `\f` by F4 | per F4 | per F4 |
| F3 | imported (`use function X\f`) or fully qualified `\X\f()` | classify the resolved target by F4 | per F4 | per F4 |
| F4 | global/resolved function `g`, by **origin** (finding 3): **(1) internal** — `function_exists($g)` ∧ `ReflectionFunction::isInternal()`, then the Domain extension policy F8; **(2) vendor user function** — `getFileName()` canonicalised with `realpath()` lies inside `realpath(<root>/vendor) . DIRECTORY_SEPARATOR`; **(3) application function** — inside `realpath(<root>/app) . DIRECTORY_SEPARATOR`; **(4) unknown origin** — `getFileName()` is `false`, `realpath()` fails (e.g. `…(16) : eval()'d code`, verified by probe), or the canonical path lies in neither directory (e.g. `tests/`, a temporary file). The boundary test is a **canonical-prefix test ending in the directory separator** (so `/repo/application/` is not `/repo/app/`), never a substring match; symlinks are resolved by `realpath()` on both sides. **Verdicts:** (1) allowed if F8 admits its extension; (2) violation in the Domain, allowed elsewhere; (3) **violation everywhere** (legacy application layer); (4) **violation everywhere** (default deny; no exception exists); not defined at all → violation in the Domain (unresolvable) | (1) per F8 only | (1), (2); never (3) or (4) |
| F5 | constant `C`, unqualified or fully qualified | `true`, `false`, `null` in **any case, with or without a leading `\`** → allowed (C1P22-4); otherwise, if unqualified in namespace N and `defined("N\\C")` → violation; else classify `\C` by F6 | per F6 | per F6 |
| F6 | global/resolved constant `K` | in a non-`user` group of `get_defined_constants(true)` → allowed **if F8 admits that group (the group is the extension name, e.g. `Core`, `pcre`, `json` — verified by probe)**; `user` group or undefined → violation **in the Domain**. **Outside the Domain, `user` constants are allowed whatever their origin** — constants carry no file, so `app/`-defined constants cannot be told from vendor ones (a recorded limit, C1P22-6) | internal only | internal, vendor or `user` (limit) |
| F7 | **dynamic invocation, defined structurally (C1P24-1):** any `Expr\FuncCall` whose name is **not a `Name`** (a variable, a string literal `'curl_init'()`, a property `($this->h)()`, an array element `$arr['k']()`, an array callable `[$o, 'm']()`, an immediately invoked closure); any `New_`, `StaticCall`, `StaticPropertyFetch` or `ClassConstFetch` whose class is an expression; any `MethodCall`, `NullsafeMethodCall`, `StaticCall` or `PropertyFetch` whose **name** is an expression; and any call to `call_user_func`, `call_user_func_array`, `forward_static_call`, `forward_static_call_array` — matched on the **unqualified or resolved** name, case-insensitively (so a `use function call_user_func as c` alias is caught) — **whatever its argument** | **in a Domain file: violation (fail closed)** — the Domain uses named classes and interfaces, never computed callables; **effect on legitimate code:** a Domain object cannot invoke a stored closure by `$fn()` or call a method by name — it takes an interface instead; closures may still be *created and passed* (e.g. to `array_map`), only *invoking an expression* is refused. **Outside the Domain:** a documented limit (literal `define` callables are still caught by F1 (iv)) | violation | documented limit |
| F9 | **literal string callables (C1P24-1):** in a Domain file, every string literal (optional leading `\`, case-insensitive) passed as an argument of **any call form — function call, method call, static call or `new`** (C1P245-7) that names an existing function (`function_exists`) — e.g. `array_map('curl_init', …)`, `usort($a, 'app_helper')`, `array_filter($xs, 'is_string')` — is classified as a function reference by F4 and F8 | violation unless F4 (1) internal and F8 admits its extension; **effect:** a string argument that happens to equal an existing function's name is treated as that function (rare; fail closed) | per F4/F8 | — |
| F10 | **Domain purity, fail closed (Q-C1-9 accepted; form per Q-C1-10; C1P242-1 … 7).** In a Domain file: **(a) functions — an exact allowlist.** Only these functions may be called or referenced (directly, by first-class callable, by F9 string or F11 callable); **every other function is a violation**, whatever extension provides it (Appendix A lists them by name). Consequently clock, sleep, environment, process, filesystem, network, output and other side-effect functions (`time`, `hrtime`, `sleep`, `getenv`, `exec`, `fopen`, `fputs`, `stat`, `syslog`, `printf`, `var_dump`, `getmypid`, `date_default_timezone_set`, `strftime`, `shuffle`, `array_rand` …) are refused **by absence**, not by enumeration. **(b) Dates (Q-C1-11 (a), recommended): no date class at all in a Domain file** — `DateTime`, `DateTimeImmutable`, `DateTimeInterface`, `DateInterval`, `DatePeriod`, `DateTimeZone` are refused in every position (`new`, static call, type declaration, `instanceof`, `catch`, `::class`, callable), because the guard cannot know statically that a variable holds a date and so cannot tell `$at->modify()` or `$at->add()` from a Domain method of the same name. C-1b needs none (τ in epoch µs, d as `Y-m-d`). In particular, constructing a date object is refused in every form — `new DateTime`, `new DateTimeImmutable` (with or without arguments; a string such as `'now'` reads the clock and cannot be classified statically — **ruled by the Principal in the review of Rev 2.4.4 (no date construction in any form; Q-C1-9)**), `date_create`, `date_create_immutable`, `date_create_from_format`, `date_create_immutable_from_format`; **any** static or instance call named `createFromFormat` whatever the receiver; `extends \DateTime` or `\DateTimeImmutable` (a subclass constructor reads the clock). **Under Q-C1-11 (a) nothing date-typed is allowed in the Domain**; under (b) a `DateTimeImmutable` parameter could be received and read only by `format()`/`getTimestamp()` — see Q-C1-11. **(c) Time formatting with an explicit input only:** of the date functions, only `gmdate($format, $timestamp)` (two positional arguments, the second not a literal `null`), `gmmktime(…)` with all six positional arguments, and `checkdate(…)` are on the allowlist — the time-zone-dependent `date`, `mktime`, `strtotime`, `getdate`, `localtime`, `idate` are not (they depend on the `date.timezone` setting, C1P242-6); named arguments or unpacking in a `gmdate`/`gmmktime` call → violation. **(d) Classes refused although their extension is admitted:** `SplFileObject`, `SplFileInfo`, `SplTempFileObject`, `DirectoryIterator`, `FilesystemIterator`, `RecursiveDirectoryIterator`, `GlobIterator`, `Directory`; **and the callback-taking classes `CallbackFilterIterator`, `RecursiveCallbackFilterIterator`, `ArrayObject`, `ArrayIterator`, plus any call named `fromCallable` (`\Closure::fromCallable`)** (C1P245-2). **(e) Language constructs refused:** `Expr\ShellExec` (backtick), `Expr\Exit_` (`exit`/`die`), `Stmt\Echo_`, `Expr\Print_`, `Stmt\InlineHTML`, `Stmt\Global_`, and any superglobal (`$GLOBALS`, `$_SERVER`, `$_ENV`, `$_GET`, `$_POST`, `$_COOKIE`, `$_FILES`, `$_REQUEST`, `$_SESSION`). **(f) Callable references:** a callable reference (string, first-class callable, array, `'X::m'`) to a function not on the allowlist, to a (b) method name, **or to any function whose permission depends on its arguments** (their arguments are unknown through a reference — FC1-1): `gmdate`, `gmmktime`, `is_a`, `get_class`, the eight `mb_*`, `sprintf`, `vsprintf`, and the flag-taking `sort`, `rsort`, `asort`, `arsort`, `ksort`, `krsort`, `array_unique` — is a violation (`array_map(mb_strtolower(...), $xs)`, `array_map('sprintf', $f, $v)`, `array_map('is_a', $o, $c, $t)` are refused). **(g) Callable positions (C1P245-2):** in a Domain file, the argument in every `callable` parameter position of an allowlisted function — found by Reflection (`ReflectionParameter` type containing `callable`: e.g. `array_map` #0, `usort`/`uasort`/`uksort`/`array_filter`/`array_reduce`/`preg_replace_callback` #1), by position **or by name** for named arguments — **must be a closure, an arrow function, a first-class callable, or a literal classified by F9/F11**; a variable, property, array element or any other expression there is a violation (`$f = 'exec'; array_map($f, $xs)` is refused); **a literal `null` is allowed there** (the `array_map(null, $a, $b)` zip idiom, harmless; RC-5); **a spread argument (`...$args`) at or before a callable position is a violation** — the guard cannot see what it puts there (RC-2). **(f′) Higher-order functions are never callables (RC-1):** any callable reference — first-class callable, F9 string, F11 array or `'X::m'` — to an allowlisted function that itself has a `callable` parameter (by Reflection: `array_map`, `array_filter`, `array_reduce`, `usort`, `uasort`, `uksort`, `preg_replace_callback`) is a violation: `array_map(array_map(...), $names, $args)` with `$names = ['exec']` would run a function named in data (verified on PHP by the re-check) **(i) Encoding and locale (Q-C1-12 (a), verified by probe):** **`mb_*` (FC1-4):** every call passes the parameter named `encoding` — its position found by Reflection (stubs: `mb_strlen` #1, `mb_substr` #3, `mb_strtolower` #1, `mb_strtoupper` #1, `mb_str_pad` #4, `mb_check_encoding` #1, `mb_str_split` #2, `mb_strpos` #3; **L7** asserts each function has it) — **as the string literal `'UTF-8'` (case-insensitive)**, positionally or by name; a literal `null`, `'auto'`, any other value, a non-literal, or a spread at or before that position is a violation — the default encoding is runtime state (`mb_strlen('é')` = 2 under ISO-8859-1, 1 with `'UTF-8'`). **`sprintf`/`vsprintf` (FC1-3):** the format must be **a single `String_` node** (no concatenation, no interpolation, no heredoc with interpolation; a plain nowdoc counts) and is scanned with the grammar `%[argnum$][flags: `-`, `+`, space, `0`, `'`c (custom padding)][width|*][.precision|.*]spec` — **there is no length field: the modifier `l` (`%ld`, `%le`, which PHP accepts) is read as the conversion and refused (fail closed, RV6-10)**, `%%` consumed; **the conversion character is matched case-sensitively against an exact set (Rev 2.4.10, PR6-5):** allowed **exactly `b`, `c`, `d`, `o`, `s`, `u`, `x`, `X`, `F`, `h`, `H`**; refused **`e`, `E`** (locale-free, but no C-1b need — minimum permitted capability, **Q-C1-13 (b), D-551**), **`f`, `g`, `G`** (locale-dependent) and **every other character** (e.g. `%D`, `%i`, `%n` — PHP itself throws `ValueError: Unknown format specifier` at run time; the guard refuses statically). **Evidence (probe 2026-12-11, PHP 8.5.11, `sprintf` and `vsprintf` alike, value 1234.5, precision 2; script SHA-256 `0c739ab8…3345`, recorded in the decision package §0.3):** under `C`: `%e`=`1.23e+3`, `%E`=`1.23E+3`, `%f`=`1234.50`, `%F`=`1234.50`, `%g`=`1.2e+3`, `%G`=`1.2E+3`, `%h`=`1.2e+3`, `%H`=`1.2E+3`; under `de_DE.UTF-8` **and** `de_DE.ISO-8859-1`: `%f`=`1234,50`, `%g`=`1,2e+3`, `%G`=`1,2E+3` (locale-dependent) while `%e`, `%E`, `%F`, `%h`, `%H` are byte-identical to `C`; argnum and custom padding (`%1$.2e`, `%'*12.2e`) also locale-free under `de_DE`. **L8** re-proves the admitted floating conversions at run time. argnum forms (`%1$f`) and custom padding (`%'*10.2f`) are classified like any other. **Sort flags (FC1-2):** in `sort`, `rsort`, `asort`, `arsort`, `ksort`, `krsort`, `array_unique`, the flags argument is absent or a constant expression built only from `SORT_REGULAR`, `SORT_NUMERIC`, `SORT_STRING`, `SORT_NATURAL`, `SORT_FLAG_CASE` (with `|`); a literal integer (e.g. `5`), a variable, `SORT_LOCALE_STRING`, or a spread at or before the flags position is a violation. **Stated limit:** PCRE character classes such as `\w` or `[[:alpha:]]` without `/u` may follow `LC_CTYPE`; C-1b's guide requires explicit ranges or `/u`; the guard does not parse patterns. **(h) Class-name strings:** `is_a()` only with its third argument absent or the literal `false`, and `get_class()` only with an argument — a runtime class-name string would autoload a class (C1P245-8) | violation | — |
| F11 | **Callable policy (A2):** callbacks are allowed when their target is statically identifiable and passes the ordinary rules; hidden or computed targets are refused. **(1) Closures and arrow functions** passed as arguments → allowed (their bodies are scanned like all code). **(2) First-class callable syntax** — `strlen(...)`, `$this->m(...)`, `Foo::m(...)` → the name resolves statically and is classified by the ordinary rules (F2–F10 for functions, §5.3 for classes); allowed if the target is allowed. **(3) Callable arrays** `[X::class, 'm']`, `['X', 'm']`, `[$this, 'm']`, `[self::class, 'm']`, `[static::class, 'm']`: a 2-element array literal whose second element is a string literal; `X::class` is classified by the class rules (a foreign class is refused as anywhere else); **a first-element string literal is classified as a class name** when it names an existing class (no autoload) or starts with `App\`; `$this`/`self`/`static` → allowed; a non-literal method name → violation (F7). Allowed only if the class is allowed in that layer (in the Domain: Communication Domain, Shared Domain or an F8-approved internal class). **(4) Callable strings** `'X::m'` (a string literal matching `^\\?[A-Za-z_][\w\\]*::[A-Za-z_]\w*$`) passed as a call argument → the class part classified as in (3). **(5) Function-name strings** → F9. **(6) Ordinary arrays and strings are not flagged** merely for containing strings: (3) applies only to 2-element literals of that exact shape whose first element is a class reference; (4) only to strings of that exact shape; plain data such as `['a', 'b']` or `'a::b'` with no existing class is not classified — **in the Domain, only a callable-shaped array or `'X::m'` string in a call-argument position whose class part looks like a class (contains `\\`, or `class_exists($x, false)`, or starts with `App\\`) and resolves to no allowed class is refused** (fail closed); every other array or string of strings is data (C1P242-5). **`[$var, 'm']` with `$var` not `$this`:** allowed when the method name is a literal not on F10 (b)/(f)'s refused names — the object came through checked code; a non-literal name → F7. **Vendor classes in F-N25** are loaded by the fixture before the scan, and the not-loaded case is tested too | per the target | per the target |
| F8 | **Domain runtime policy (finding 5): internal functions, constants and — since Rev 2.4.1 (C1P24-3) — classes are admitted only from an approved extension list** — `ReflectionFunction::getExtensionName()` for functions, `ReflectionClass::getExtensionName()` for class-like names (checked after the no-autoload existence test of §5.1), the `get_defined_constants(true)` group for constants (group names equal extension names, case included — verified; `SPL` and `ctype` define no constants). So `\PDO` (`PDO`), `\ReflectionFunction` (`Reflection`), `\CurlHandle` (`curl`) and `random_int` (`random`) are refused in the Domain; `\DateTimeImmutable` (`date`; **admitted by F8, refused in the Domain by F10 (b)**), `\InvalidArgumentException` (`SPL`), `\JsonSerializable` (`json`) are admitted. **F8 is an extension gate, not a purity gate:** approved extensions still contain clock, I/O and process functions (`time()`, `date()`, `microtime()`, `file_put_contents()`, `exec()` in `standard`/`date`; `SplFileObject` in `SPL`); keeping them out of the Domain is left to review and C-1b's design (time enters as an argument, C1P-11) — **now enforced by F10 (Q-C1-9 accepted)**. **Approved:** `Core`, `standard`, `date`, `pcre`, `json`, `SPL`, `ctype`, `mbstring` (**approved by the Principal, 2026-12-10**). Any other extension's function or constant in the Domain → violation, **whatever the machine has loaded**; a polyfilled user function (an extension missing) is a vendor user function → violation in the Domain, with a message naming the missing extension. **Reproducible baseline:** every evidence run records `php -v` and `php -m`; a guard assertion (L5) checks that the approved extensions are loaded and fails with a clear message if not, so a machine without them cannot silently produce a different verdict | approved extensions only | — |

**Residual limit (stated, not hidden):** a function `N\f` defined only by a file loaded *after* the scan's bootstrap would shadow `\f` at run time without the guard seeing it. F1 forbids such declarations inside Communication; a declaration inside Communication's namespace from outside Communication is outside this guard's reach and is recorded as a limit. **Also (C1P22-7; finding 5):** the loaded extensions are no longer a silent input — F8 admits only the approved list and L5 fails if one is missing.

**Which rule decides (C1P22-2):** after rule 0 and rule 3 (the inventory, e.g. N15's `use function App\Contexts\Membership\f`), **every function or constant name — unqualified, qualified, imported with `use function`/`use const`, or fully qualified — is decided only by F1–F11**, never by §5.3 rules 1, 2, 4, 5 or 6. Class-like names keep §5.3. **Order of evaluation (C1P242-8; CHK-5):** rule 0 → rule 3 (inventory) → F1 → F7 → **F2–F6 (resolve each function and constant name to its candidates and origin) and F9 (string callables → function names)** → F8 (extension admission for classes and constants) → F10 (Domain purity: allowlist, dates, refused classes, constructs, callable references) → F11 (callable shapes) → §5.3 for any class part.

### 5.2 Name resolution (`tests/Architecture/Support/CommunicationDependencyScan.php`, new)
- Parse every `.php` file under `app/Contexts/Communication` with `ParserFactory::createForNewestSupportedVersion()`; traverse with `NameResolver`. **A parse error is a violation** ("unparseable: <path>"), never a skip (fail closed).
- **Which files — the exact predicate (PR-B), applied to the repository-relative path `p` of every file under `app/Contexts/Communication`, in this order:**
  1. `preg_match('/\.blade\.php$/i', p)` → **violation "template under Communication"**, whatever the content (Communication has no views; Q-14);
  2. `str_ends_with(p, '.php')` (lower case, exact) → **parsed as PHP** (§5.2–§5.3);
  3. otherwise, if the content contains `<?php` or `<?=` (case-insensitive) → **violation "PHP outside a `.php` file"** (`.inc`, `.PHP`, `.phtml`, Markdown with a PHP example);
  4. every file, parsed or not, also gets the text rules (§5.4).
  The generic `.php`-suffix test is never relied on for `.blade.php`: step 1 runs first.
- **Collect every `Node\Name` after resolution** (C1P-1), lower-cased, without the leading `\`, in every position — `new`, static calls, **class constant fetches, static property fetches**, `instanceof`, types (incl. nullable, union, intersection), `extends`/`implements`, **`TraitUse` and its adaptations**, attributes, `catch`, `::class`, **qualified function calls and qualified constant fetches**, `use` items of every kind (`function`, `const`; groups expanded with each item) — **except**: (a) unqualified **function and constant** names — they are **not** resolved by `NameResolver` and are classified by §5.1a instead; (b) a `GroupUse` prefix on its own (classified through its expanded items); (c) the `Namespace_` declaration, which has its own rule (§5.3 rule 0).
- **Strings:** `String_`, `InterpolatedStringPart`, heredoc and nowdoc values are scanned **case-insensitively** for `app\…` qualified names (single or doubled backslashes, normalised), each classified like a name (`class_alias('App\\Models\\User', …)`, container keys).
- **Whole-namespace imports (C1P-8):** no special detection. Each `use` item is classified like any name: `use App\Models;` is a legacy `App\` name → violation; `use App\Contexts\Organisation\Application\Published as P;` is not an exact allowlisted class → violation. **Namespace aliases of published namespaces therefore fail closed** (documented; test N28).
- **Not names any more (C1P-9 (a)):** class names in PHP **comments and docblocks** are not flagged (C-0 flagged them as text). Tables in comments stay flagged by the text rule.
- `self`/`static`/`parent` resolve to the enclosing class (the `MembershipSourceScan` precedent).

### 5.3 Classification (default deny)
**Rule 0 (C1P-7; C1P2-3; PR-B):** the file predicate of §5.2 (`.blade.php` and PHP outside a `.php` file are violations); every parsed file's `namespace` lies under `App\Contexts\Communication\` and matches its path (PSR-4); otherwise a violation. PHP examples belong in `developer_guide/`. **Order of evaluation (C1P2-2), first match decides:** rule 0 → rule 3 (prohibited inventory, for the precise diagnostic) → **layer direction and Domain purity (§5.1)** → rules 1, 2, 4, 5, 6. So a Domain file naming Shared `Infrastructure` or Communication `Application`/`Infrastructure` is a violation before rules 1–2 can allow it. **Matching (C1P-9 (c), (d)):** a namespace prefix matches only up to a separator (`App\Contexts\SharedX` is not `Shared`); every comparison — inventory, allowlist, `published-language.json` — is lower-cased.

For each collected name N:
1. `app\contexts\communication\…` → allowed.
2. `app\contexts\shared\…` → allowed (A-6 governs Shared's contents).
3. N, or any namespace prefix of N, in the **prohibited inventory** → violation, **even if published**. The inventory, verified against `app/` on 2026-12-10:
   - **the Membership context**: `App\Contexts\Membership` (whole namespace; D-210);
   - **membership-family and user models**: `App\Models\Member`, `App\Models\MemberImportJob`, `App\Models\MembershipApplication`, `App\Models\MembershipFee`, `App\Models\MembershipPayment`, `App\Models\MembershipRenewal`, `App\Models\MembershipType`, `App\Models\ElectionMembership`, `App\Models\CommitteeMemberProjection`, `App\Models\User`, `App\Models\OrganisationUser`, `App\Models\UserOrganisationRole`;
   - **the legacy newsletter** (15 classes): `App\Models\OrganisationNewsletter`, `App\Models\NewsletterRecipient`, `App\Models\NewsletterAuditLog`, `App\Models\NewsletterAttachment`, `App\Services\NewsletterService`, `App\Services\LegacyNewsletterFreeze`, `App\Jobs\SendNewsletterBatchJob`, `App\Jobs\DispatchNewsletterBatchJob`, `App\Mail\OrganisationNewsletterMail`, `App\Events\Newsletter\NewsletterEmailSent`, `App\Events\Newsletter\NewsletterEmailFailed`, `App\Listeners\Newsletter\UpdateNewsletterCounters`, `App\Http\Controllers\Membership\OrganisationNewsletterController`, `App\Http\Controllers\NewsletterUnsubscribeController`, `App\Exceptions\InvalidNewsletterStateException` *(all 27 inventory classes verified to exist in `app/` on 2026-12-10; L2 keeps it so)*.
4. `app\contexts\<other>\…` → allowed **only** in `Communication/Infrastructure/` **and** only if N is in `CONSUMER_ALLOWLIST` **and** in `published-language.json`; otherwise a violation (Domain, Infrastructure, or an unpublished Application class of another context — all rejected). In a Domain file, the Domain-purity rule (§5.1) applies first.
5. any other `app\…` name (the legacy application layer: `App\Models`, `App\Services`, `App\Http`, `App\Traits`, `App\Observers`, `App\Console`, …) → **violation** (default deny; closes most of C0b2R-6). The inventory in 3. gives the precise diagnostic; 5. guarantees nothing outside it slips through.
6. any other name (PHP built-ins, vendor namespaces) → allowed **outside the Domain** by this guard (framework rules for Application belong to A-2); **in the Domain only PHP internal classes, functions and constants from F8's approved extensions** (§5.1, F8).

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
**Execution rule (PR-D), binding for C-1a and C-1b:** no production file — and no change to the scan's logic — is written before the behavioural test for it has been **run and its failing result recorded** (command, HEAD plus "uncommitted", exit status, the failing test names and the reason). One behaviour at a time. GREEN is the minimum that passes. Refactoring only while every test stays green. No test is weakened, skipped or deleted to make an implementation pass; any change to an existing assertion is listed in the RED record (kept / remapped / inverted) before the code changes. A test that only asserts that a class exists is not a RED. Positive and negative controls are both demonstrated after GREEN. An independent read-only review closes each slice.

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
| N31a | `Infrastructure/Mail/x.blade.php` — once with PHP, once **with no PHP at all** | violation "template under Communication" (predicate step 1, PR-B) — the second variant proves the rule does not depend on content |
| N31b | `x.inc`, `X.PHP`, `x.phtml`, `README.md` each containing `<?php` (and one with `<?=`) | violation "PHP outside a `.php` file" (step 3) |
| N31c | `README.md` without PHP | allowed by the predicate (text rules only) |
| N32 | a Domain file naming a class that exists nowhere (`\Nope\Missing`) | violation: unresolvable (C1P2-1) |
| N33 | two cases, both named N33 (as on the branch): `\Illuminate\Support\php_binary()` — a real vendor function → "F4 (2)"; and `\Illuminate\Support\collect([])` — **does not exist in `laravel/framework` 12** (Rev 2.4.12/13) → "F4" unresolvable — in a Domain file | violation (C1P2-1) |
| F-N1 | Domain: unqualified `collect([])` in `namespace App\Contexts\Communication\Domain\Newsletter;` (global `\collect` is a vendor user function) | violation (F2 → F4) |
| F-N2 | Domain: unqualified `sprintf()` in a **fixture-only namespace** `App\Contexts\Communication\Domain\FixtureShadow` (virtual Domain path), where the fixture defines `App\Contexts\Communication\Domain\FixtureShadow\sprintf` (shadowing). PHP cannot undefine a function, so the shadow lives in a namespace no other test or real file uses (C1P22-3) | violation (F2) |
| F-N3 | a Communication file declaring `function helper() {}` or `const LIMIT = 3;` at namespace level, or calling `define('X', 1)`, `DEFINE('X', 1)`, `\define('X', 1)`, or `use function define as d; d('X', 1);` | violation (F1) |
| F-N11 | `if (true) { function helper() {} }` inside a Communication class file's namespace, and a named function declared inside a method body | violation (F1 (i), finding 1) — by the real scan, not a text search |
| F-N12 | `call_user_func('define', 'X', 1)`, `call_user_func_array('\\define', ['X', 1])`, `array_map('DEFINE', …)` | violation (F1 (iv), finding 2) |
| F-N13 | Domain: `$fn()`, `call_user_func($name)`, `new $class()`, `$obj->$method()`, `$class::$method()` | violation (F7, finding 2) |
| F-N14 | a function defined by `eval` in a fixture-only namespace, called fully qualified from Infrastructure | violation (F4 (4) unknown origin, finding 3) |
| F-N15 | a function defined in a fixture file **created at test time in a temporary root outside `app/` and `vendor/`** (unique fixture-only namespaced name, guarded by `function_exists`), called from Infrastructure | violation (F4 (4)) |
| F-N16 | Domain: an internal function from a non-approved extension present on the test machine (chosen at RED from `php -m`, e.g. `curl_init` or `iconv`) | violation (F8) |
| F-N17 | a **temporary root** (created by the test in the system temp directory, never the repository root) containing `app/` and `application/`; a fixture function under `<tmp>/application/x.php`, unique fixture-only name. **F4's root is a constructor parameter of `CommunicationDependencyScan`** (default: the repository root) | classified (4) unknown, not (3) application — the canonical prefix ends in the separator (finding 3; C1P24-4) |
| F-N18 | Domain: `'curl_init'('x')`, `($this->h)()`, `$arr['k']()`, `[$o, 'm']()`, `(fn () => 1)()`, `$o->{$m}()`, `$class::CONST` with an expression class, `use function call_user_func as c; c('strlen', 'x')` | violation (F7, C1P24-1) |
| F-N19 | Domain: `array_map('curl_init', $xs)`, `usort($a, 'app_helper_from_app_helpers')`, `array_filter($xs, 'random_int')` | violation (F9 → F4/F8) |
| F-N20 | any layer: `eval('…')`, `include 'x.php'`, `require_once __DIR__ . '/y.php'` | violation (F1 (v), C1P24-2) |
| F-N21 | Domain: `new \PDO(…)`, `\ReflectionFunction`, `\CurlHandle` as a type | violation (F8 classes, C1P24-3) |
| F-N22 | Domain, one case per refused category — F10 (a) by absence, `SplFileObject` by F10 (d): `time()`, `usleep(1)`, `getenv('X')`, `exec('ls')`, `file_get_contents('x')`, `mail(…)`, `new \SplFileObject('x')` | violation (F10 (a), (d)) |
| F-N23 | Domain: `new \DateTimeImmutable()`, `new \DateTimeImmutable('now')`, `new \DateTimeImmutable($s)`, `date_create_immutable('+1 day')`, `\DateTimeImmutable::createFromFormat('Y-m-d', $s)` | violation (F10 (b)) |
| F-N24 | Domain, **the F10 (c) conditions on the allowlisted functions (CHK-1):** `gmdate('Y')` (no timestamp), `gmdate('Y', null)` (literal `null`), `gmdate(format: 'Y', timestamp: $t)` (named), `gmdate(...$a)` (unpacked), `gmmktime(0, 0, 0)` (fewer than six) | violation (F10 (c); fail closed) — `date`, `mktime`, `strtotime` are refused by absence (F-N29) |
| F-N25 | Domain: `array_map('time', $xs)`, `array_map([\PDO::class, 'quote'], $xs)`, `usort($xs, 'App\\Models\\User::compare')`, `array_map(['Vendor\\Pkg\\Helper', 'h'], $xs)` with an existing vendor class, `array_map([$this, $name], $xs)` | violation (F9/F10, F11 (3)(4), F7) |
| F-N26 | Domain: `fputs($h, 'x')`, `stat('x')`, `syslog(1, 'x')`, `printf('x')`, `getmypid()`, `date_default_timezone_set('UTC')`, `strftime('%Y')`, `shuffle($a)` | violation (F10 (a): not on the allowlist — C1P242-1, -7, -10) |
| F-N27 | Domain: `` `ls` ``, `exit(1)`, `echo 'x'`, `print 'x'`, inline HTML, `global $x`, `$_SERVER['REQUEST_TIME']`, `$GLOBALS['a']` | violation (F10 (e), C1P242-2) |
| F-N28 | Domain: `array_map('date', ['Y'])`, `array_map(date(...), ['Y'])`, `array_map(gmdate(...), $xs)`, `[\\DateTimeImmutable::class, 'createFromFormat']`, `'DateTimeImmutable::createFromFormat'`, `[$at, 'createFromFormat']` | violation (F10 (f), C1P242-3) |
| F-N29 | Domain: `date_create_from_format('Y', 'x')`, `$at->createFromFormat('Y', 'x')`, `final class Instant extends \\DateTimeImmutable {}`, `date('Y', $t)`, `mktime(0,0,0,1,1,2026)` | violation (F10 (b), (c): time-zone-dependent functions not allowlisted — C1P242-4, -6) |
| F-N30 | Domain: a method with a `\DateTimeImmutable $at` parameter; `$at->modify('+1 day')`; `$at->add(new \DateInterval('P1D'))`; `instanceof \DateTimeInterface`; a `\DateTimeZone` | violation (F10 (b), Q-C1-11 (a); C1-3) |
| CE-1 | **Combined enforcement (C1-4):** `use function exec as run; run('x');` in Domain | violation (import resolved → F10 (a)) |
| CE-2 | `array_map(exec(...), $xs)` in Domain | violation (first-class callable → F10 (f)) |
| CE-3 | `array_map(fn ($x) => exec($x), $xs)` in Domain | violation (the closure's body is scanned → F10 (a)) |
| CE-4 | `usort($xs, [self::class, 'cmp'])` where `cmp()` calls `time()` | violation **at `cmp()`'s body** (every Domain file and method is scanned; an allowed callback cannot carry a refused call) |
| CE-5 | `array_map('EXEC', $xs)`, `array_map('\\exec', $xs)` in Domain | violation (F9 case-insensitive, leading `\` → F10 (a)) |
| CE-6 | Domain file in namespace N with an unqualified `strlen()` while a fixture-only namespace defines `N\strlen` | violation (F2 shadowing) |
| CE-7 | `$f = 'strlen'; $f('x');` in Domain | violation (F7 — even for an allowlisted name) |
| CE-8 | `use function App\Contexts\Communication\Domain\Newsletter\x as strlen; strlen();` | violation (F3 → F4: the alias resolves to an undeclared, unresolvable function; C1P245-9) |
| CE-9 | a function from an approved extension that is **not** on Appendix A (`str_rot13`, `levenshtein`) | violation (F10 (a) — extension admission alone is not enough) |
| CE-12 | Domain: `iterator_to_array($it)`, `ctype_digit($s)` (removed), `mb_strlen($s)` (no encoding), `mb_strtolower($s, $enc)` (non-literal), `sprintf('%.2f', $x)`, `sprintf($fmt, $x)`, `sort($xs, SORT_LOCALE_STRING)` | violation (F10 (a), (i); Q-C1-12) — and `mb_strlen($s, 'UTF-8')`, `sprintf('%d %s %.2F', …)` **allowed**. **Added in Rev 2.4.9:** `array_map(mb_strtolower(...), $xs)`, `array_map('mb_strlen', $xs)`, `array_map(sprintf(...), $f, $v)`, `array_map('vsprintf', $f, $v)`, `array_map('array_unique', $a, $fl)`, `array_map('is_a', $o, $c, $t)` (FC1-1); `sort($xs, 5)`, `sort($xs, $f)`, `sort(...$a)` (FC1-2); `sprintf('%1$f', $x)`, `sprintf("%'*10.2f", $x)`, `sprintf('%G', $x)`, `sprintf('a' . $f, $x)` (FC1-3); `mb_strlen($s, null)`, `mb_strlen($s, 'auto')`, `mb_strlen(...$a)` (FC1-4) — all violations. **Added in Rev 2.4.10 (PR6-5):** `sprintf('%D', $x)`, `sprintf('%i', $x)`, `sprintf('%g', $x)`, `vsprintf('%.2G', $a)` — violations; `sprintf('%.2e', $x)`, `sprintf('%E', $x)`, `vsprintf('%e', $a)` — violations (**Q-C1-13 (b), D-551**); `sprintf('%.2F|%h|%H|%b|%o|%c', …)` allowed. Each negative case asserts the **reported rule and conversion** (e.g. "F10 (i): conversion `g`"), so a parser or fixture error cannot pass as a detection (PR6-6) |
| CE-11 | Domain: `array_map(array_map(...), $names, $args)`, `array_map('array_map', $n, $a)`, `array_reduce($xs, array_map(...), $init)`, `usort($xs, 'usort')`; `array_map(...$args)`; `array_filter(...$a)` | violation (F10 (f′), (g); RC-1, RC-2) — and `array_map(null, $a, $b)` **allowed** (RC-5) |
| CE-10 | Domain: `$f = 'exec'; array_map($f, $xs)`, `array_filter($xs, $this->cb)`, `usort($xs, callback: $c)` (named), `\Closure::fromCallable($n)`, `new \CallbackFilterIterator($it, $cb)`, `new \ArrayObject($a)`, `is_a($x, $cls, true)`, `get_class()` | violation (F10 (g), (d), (h); C1P245-2, -8) |
| F-N9 | Domain: `use function App\Contexts\Communication\Domain\Newsletter\helper; helper();` (an own-namespace function import) | violation (F1 forbids the declaration; F3 → F4 unresolvable) — not allowed by §5.3 rule 1 (C1P22-2) |
| F-N10 | Infrastructure: a **qualified** call to a global helper from `app/Helpers` (e.g. `\current_organisation_id()`, taken by name at RED) | violation (F4 decides, not rule 6; C1P22-2) |
| F-N4 | two cases, both named F-N4: `use function Illuminate\Support\php_binary as c; c();` → "F4 (2)"; `use function Illuminate\Support\collect as c; c();` → "F4" unresolvable (Rev 2.4.12/13) | violation (F3 → F4) |
| F-N5 | Domain: unqualified `undefined_fn()` (exists nowhere) | violation "unresolvable" (F4) |
| F-N6 | any layer: a global function defined in `app/Helpers/*.php` (taken from the bootstrap at RED, by name) | violation (F4, legacy `app/`) |
| F-N7 | Domain: `use const App\Models\FOO;` and an unqualified constant `UNDEFINED_C` | violation (F3/F6, F5/F6) |
| F-N8 | Domain: a constant defined by `define()` in a fixture with a **unique fixture-only name**, guarded by `defined()` (group `user`), referenced unqualified | violation (F6) |
| P1 | Communication's own classes, grouped, aliased | allowed |
| P2 | `App\Contexts\Shared\Domain\ValueObjects\TenantId` (incl. `as T`) | allowed |
| P3 | PHP built-ins **outside the Domain** (`\DateTimeImmutable` in Infrastructure; `\InvalidArgumentException`, enums anywhere) | allowed (C1P245-1) |
| P4 | a fixture: allowlisted **and** listed published class in Infrastructure, plain and aliased (C0b2R-4) | allowed |
| P5 | `newsletter_series_id` column; `communication_newsletter_deliveries` table; class `NewsletterIssue` in Communication | allowed |
| P6 | `FunctionalAct::sendNewsletter` as a **string or method name** | allowed (not a class reference) |
| P7 | a fixture allowlist entry written in different case from `published-language.json` | allowed (lower-cased comparison, C1P-9 (d)) |
| P8 | a backed enum, `\JsonSerializable`, `\InvalidArgumentException` in a Domain file | allowed (internal; **no date class**, F10 (b) — `\DateTimeImmutable` removed from this case in Rev 2.4.6, C1P245-1) |
| P9 | `\sprintf('%s', $x)` (**Rev 2.4.12/13**, as on the branch: a literal format — an argument-less `\sprintf()` is refused by F10 (i)), `use function sprintf;`, `\count($xs)`, `\PHP_EOL`, `\PHP_INT_MAX` in a Domain file | allowed (internal function or constant, C1P2-1) |
| F-P1 | Domain: **unqualified** `sprintf('%d', 1)` (**Rev 2.4.12/13**, literal format, as on the branch), `count($xs)`, `strlen($s)` with no namespaced definition | allowed (F2 → F4 internal) |
| F-P2 | Domain: unqualified `PHP_EOL`, `PHP_INT_MAX`, `true`, `NULL`, and fully qualified `\true`, `\FALSE`, `\null` | allowed (F5 literals; F6 internal; C1P22-4) |
| F-P3 | Infrastructure: unqualified `collect()` (a vendor helper) | allowed outside the Domain (F4) |
| F-P4 | Domain: a closure created and passed (`array_map(fn ($x) => $x, $xs)`, `usort($xs, function ($a, $b) {…})`) | allowed (closures are not declarations, finding 1; passing is not invoking, F7) |
| F-P5 | Domain: `preg_match()`, `json_encode()`, `mb_strlen($s, 'UTF-8')`, `PREG_SPLIT_NO_EMPTY`, `JSON_THROW_ON_ERROR` | allowed (F8 approved extensions) |
| F-P6 | Domain: `array_filter($xs, 'is_string')`; `throw new \InvalidArgumentException(…)`; `implements \JsonSerializable` | allowed (F9/F8). **Changed in Rev 2.4.5 (C1-3):** the earlier positive cases "a method taking `\DateTimeImmutable $at` calling `format`, `getTimestamp`, `modify`" are **removed** — `modify()` derives a new date object and contradicts the date rule; under Q-C1-11 (a) the whole date-typed case is now negative (F-N30) |
| F-P7 | Domain: `gmdate('c', $t)`, `gmmktime(0, 0, 0, 1, 1, 2026)`, `checkdate(2, 29, 2028)` | allowed (F10 (c) with explicit input) |
| F-P8 | Domain: `array_map(fn ($x) => $x->id(), $xs)`, `usort($xs, [self::class, 'compare'])`, `array_map([$this, 'normalise'], $xs)`, `array_map(strlen(...), $xs)`, `usort($xs, 'App\\Contexts\\Communication\\Domain\\Newsletter\\Issue::compare')`, and plain data `in_array($x, ['a', 'b'])` | allowed (F11 (1)–(4), (6)) |
| F-P9 | Domain: `in_array($state, ['draft', 'sent'])`, `$formats = ['Y-m-d', 'H:i']`, `const STATES = ['queued', 'failed']` | allowed (data; F11 (6), C1P242-5) |
| F-P10 | Domain: a representative sample of Appendix A — `strlen`, `sprintf`, `array_map`, `preg_match`, `json_encode`, `mb_strlen($s, 'UTF-8')`, `intdiv` | allowed (F10 (a), (i)); the date cases are F-P7 |
| L5 | every F8-approved extension is loaded in the running PHP | holds; otherwise a clear failure naming the missing extension |
| L6 | every Appendix A function exists in the running PHP and belongs to an F8-approved extension; **its "first PHP version" is asserted against Appendix B's table (Reflection cannot give it, C1P245-9)**; **the guard's PHP floor is the project's (`composer.json`: `^8.3`) — Appendix A contains no function newer than 8.3** (CHK-2) | holds; otherwise a clear failure naming the function |
| L7 | every allowlisted `mb_*` function has a parameter named `encoding` (Reflection), at the position F10 (i) uses (FC1-4) | holds; otherwise a clear failure naming the function |
| L8 | **runtime locale check (Rev 2.4.10, PR6-5):** for every admitted floating conversion (`F`, `h`, `H` — `e`/`E` are refused, D-551), `sprintf` and `vsprintf` produce byte-identical output under `C`, `de_DE.UTF-8` and `de_DE.ISO-8859-1`, with `.` as the decimal separator; and `f` differs under `de_DE` (the positive control that the locale switch took effect); the original locale is restored | holds; a **missing locale is a failure naming it** (never a skip); `locale -a` recorded per run |
| L1 | every `CONSUMER_ALLOWLIST` entry is in `published-language.json` | holds (vacuous today; planted fixture proves it fails) |
| L2 | every inventory class exists in `app/` (the list is grounded) | holds |
| L3 | every entry under `App\Contexts\<X>\Application\` | holds; a fixture Platform Infrastructure entry fails |
| L4 | no Governance entry while `GOVERNANCE_ADMISSION = null` | holds; a fixture `AuthorityAnswer` entry fails |
**Untested by design:** names and callables built at runtime outside the Domain (in the Domain, F7 refuses every computed call); reflection on runtime strings; a namespaced function defined outside Communication and loaded after the bootstrap (§5.1a residual limit); a future composer `autoload.files` entry outside `app/` and `vendor/` (none today — verified; it would fail closed as origin 4); class names in comments (no longer flagged, §5.2). **Indirect execution through objects the Domain received (FC1-7):** `json_encode` calls `jsonSerialize`, `count` calls `Countable::count`, string functions call `__toString`, comparisons and sorts compare objects, and `foreach` drives a user iterator — the code that runs belongs to the objects passed in (Domain and Shared classes are scanned; foreign implementations of Domain interfaces are ports); removing `iterator_to_array` does not mean no such route remains. **Fixture hygiene (C1P24-4):** every fixture function and constant has a unique, fixture-only namespaced name guarded by `function_exists`/`defined`, so the suite survives `--repeat` and no fixture leaks into another test; fixture files live in a temporary root, never in the repository.

## 8. C-1b: the Communication domain foundation

### 8.1 Files (Domain only, `app/Contexts/Communication/Domain/Newsletter/`)
`Series`, `SeriesRef`, `Issue`, `IssueId`, `SendCommandKey` (the send command's idempotency key, S7P-13), `DeliveryKey` (issueId, personRef — the key passed to the mail port, S-7 §4), `SendSnapshot`, `Recipient`, `PersonRef` (Communication's own value for an organisation's person reference — the ubiquitous term of S-7 and M-TDD-01; **ruled Q-C1-8 (c) with (b) until then: opaque and non-empty** (D-19): no format check, no `@` heuristic, no import of Membership's `PersonRef` or of Organisation's unpublished `IssuedPersonRef`), `AnswerEvidence`, `Delivery`, `DeliveryState` (enum), `ExclusionReason` (enum), `ProviderOutcome` (enum: `NotReceived`, `Accepted`, `Rejected`, `Pending`, `Indeterminate`), `AttemptToken`, `InvalidNewsletterValue`, `NewsletterTransitionRefused`. `TenantId` from Shared. Each is in scope because S-7 §4 Domain names it or its invariant needs it; nothing else is added. **The Domain uses no date objects (F10 (b), C1-5): time enters as epoch-microsecond `int`s and a day as a `Y-m-d` string; tokens and time enter as arguments** (`now`, `startedAt`, `lease`, `bound`, `AttemptToken`) — the domain never reads a clock (C1P-11).

### 8.2 TDD
Per behaviour, under §7's **execution rule (PR-D)**: RED **run and recorded** before the production code (the test fails because the behaviour is missing — a missing class counts only when the test asserts behaviour, never existence), minimum GREEN, refactor while green, regression. No persistence, concurrency, Application, port or adapter code in C-1b. Tests in `tests/Unit/Contexts/Communication/Domain/Newsletter/` (`SeriesTest`, `IssueTest`, `SendSnapshotTest`, `DeliveryTest`, `TenantIsolationTest`, **`DomainTypingTest`** (D-20)), no database, no Laravel.

### 8.3 Invariants and their tests
| # | Invariant (source) | Test |
|---|---|---|
| D-1 | A `Series` belongs to one organisation (`TenantId`). **Closing (PR-C1; Q-C1-7):** the approved sources name `CloseSeries` (S-7 §4, §8 C-2, AC-3; ADR §2 item 5) but **define none of its effects** — neither on new drafts and sends, nor on already `queued` deliveries. The nearest rule (S-7 Q-13: "its `queued` deliveries continue") is about **designation withdrawal**, a different act. **C-1b therefore implements no closing behaviour:** `Series` has an `open` state only, no `close()` operation, and `Delivery` takes no series state as input — so no interpretation can be implemented by accident. **Ruled (Q-C1-7): no closing in C-1b; the closing semantics are decided for C-2** (the queued-deliveries recommendation is not an approved invariant). | `SeriesTest` (D-1 covers organisation membership only) |
| D-2 | Opt-out per series by `PersonRef`; re-subscribe allowed; idempotent (Q-7) | `SeriesTest` |
| D-3 | `Issue`: non-empty subject; **plain-text** body (Q-9); editable only as draft; **sent once** (S-7 §4) | `IssueTest` |
| D-4 | Repeat semantics (S7P-13): the same `SendCommandKey` returns the existing send; a different send of a sent issue is refused | `IssueTest` |
| D-5 | `SendSnapshot` is immutable; holds τ (epoch µs), d (`Y-m-d`), recipients `{PersonRef, inclusion basis}` unique per person, and `AnswerEvidence` for K-4, K-5, K-7 (§8.4); **no address**: the snapshot has no address field (structural; ADR §2 item 6; AC-5); `PersonRef` per D-19 **D-20 feasibility (RV6-8):** PHP allows one variadic per signature, so recipients enter as the trailing `Recipient ...$recipients` and the K-4, K-5 and K-7 `AnswerEvidence` as three named parameters; C-2's rebuilding of a Series with its opt-outs will need the §8.1 collection-value-object amendment | `SendSnapshotTest` |
| D-6 | An empty recipient set is a **complete** snapshot (zero deliveries), never a failure (S-7 §4) | `SendSnapshotTest` |
| D-7 | `Delivery` per (issue, recipient): states `queued`, `handed-to-provider`, `accepted`, `rejected`, `failed`, `excluded(reason)`, `outcome-unknown` (M-TDD-01 :185 + Q-15) | `DeliveryTest` |
| D-8 | Claim only from `queued`, or `failed` below the bound, with no open attempt; a second claim is refused (S7R23-1, S7R23-5) | `DeliveryTest` |
| D-9 | At claim, an opted-out recipient → `excluded(opted-out)` and the attempt cleared (§4.3; the linearisation itself is C-4's PostgreSQL test) | `DeliveryTest` |
| D-10 | A result applies only with the matching `AttemptToken` (compare-and-set); a stale token changes nothing (S7R24-4) | `DeliveryTest` |
| D-11 | Mapping: `NotReceived` → `failed` (`attempts`+1); `Accepted` → `accepted`; `Rejected` → `rejected`; `Pending` → `handed-to-provider`; `Indeterminate` → `outcome-unknown`, **never `failed`** (S7R23-2) | `DeliveryTest` |
| D-12 | `handed-to-provider` is never recorded without a provider outcome (S-7 §4.4) | `DeliveryTest` |
| D-13 | Sweep: an open attempt older than the lease → `outcome-unknown` (token kept); `outcome-unknown` is never claimable; **a late outcome with the matching token supersedes it, each case tested (C1P-4):** `Accepted` → `accepted`, `Rejected` → `rejected`, `NotReceived` → `failed` (retryable), `Pending` → `handed-to-provider`, `Indeterminate` → stays `outcome-unknown` (S7R23-3) | `DeliveryTest` |
| D-20 | **Typed temporal representations, no generic escape hatch (the Principal's reviewer, 2026-12-11; FC1-5):** for every member **declared in** a Domain class (`getDeclaringClass()`; inherited members of `\Exception`, enums etc. are not checked), every public method parameter and return type and every public property is declared and none of its parts (union and nullable types broken into parts) is `mixed`, `object` or `iterable`; constructors are exempt from the return-type check; `jsonSerialize` must narrow from `mixed`. **No generic containers — a type allowlist (Rev 2.4.10, the Principal's reviewer, PR6-6; strengthened after the independent review, RV6-4):** every part of a public parameter, return or property type must be one of: `int`, `string`, `bool`, `float`, `null`, `void`, `never`, `self`, `static`, an enum or class declared under `App\Contexts\Communication\Domain\`, or `TenantId`; **`array` is allowed only as a return type**. Everything else is refused — including `mixed`, `object`, `iterable`, `callable`, `\Closure`, `\Traversable`, `\IteratorAggregate`, `\ArrayAccess`, `\Countable`, `\Stringable` and every other PHP or foreign class. **Every Domain class, enum aside, is `final`** (CLAUDE.md Rule 10), so no subclass defined outside the Domain can stand in for a Domain type; `DomainTypingTest` checks both rules — **collections enter as typed variadic parameters** (e.g. `Recipient ...$recipients`, which PHP enforces element by element) or, only by a reviewed amendment of §8.1, as an owned collection value object; `array` return types are allowed for values the Domain itself built. **Claim, stated no stronger than the test:** given the type allowlist and `final` classes, no date object (or any other foreign object) can arrive through a **public** typed input; non-public members, closure parameters and values a caller smuggles through a Domain object's own state are a stated limit — the static guard bans *naming* date classes (F10 (b)) and D-20 bans *generic* public inputs; neither tracks object flow. **The temporal representation itself is tested behaviourally in D-5** (τ as epoch-µs `int`; d as `Y-m-d`, validated with `checkdate`, so `2026-02-30` is refused) — Reflection cannot decide what is "temporal" | `DomainTypingTest`; `SendSnapshotTest` |
| D-18 | **Contact outcomes (C1P-4; S-7 §4 `DeliverPending` (2), S7R24-3/4):** with the matching token, `no-contact` → `excluded(no-contact)`, `unknown-person` → `excluded(unknown-person)`, `unavailable` → attempt cleared, state unchanged; a stale token writes nothing | `DeliveryTest` |
| D-19 | **`PersonRef` is opaque and non-empty (Q-C1-8 ruling, C1P24-5):** an empty or whitespace-only value is refused; any other string is accepted unchanged and compared by exact equality; no format is checked or inferred; the value never appears in an exception message (D-17) | `SendSnapshotTest` / `SeriesTest` (opt-outs) |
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
| C-1b | `tests/Unit/Contexts/Communication/Domain/Newsletter/*Test.php` (6 files, incl. `DomainTypingTest`, D-20) | the invariants |
| C-1b | `developer_guide/communication/03_c1b_domain.md` (new), `00_index.md` | guide |
| C-1b | `docs/publicdigit/communication/evidence/<date>-pbdigit446-c1b/` (new) | evidence |
| both | the register, PBDIGIT-446, this plan, `.claude/CONTEXT-publicdigit.md`, the session log | records |
**Nothing else.** In particular: no `published-language.json`, no `bounded-contexts.yaml`, no `config/`, `routes/`, `database/`, Governance or Organisation file. If one becomes necessary: stop (§13).

**The guide correction (Q-C1-4) is made in C-1a's commit**, where the allowlist becomes enforced: guide 01 then states that C-0 did **not** enforce the published-contract allowlist and that C-1a does (C1P-12).

## 11. Acceptance criteria
**C-1a:**
| # | Criterion | Evidence |
|---|---|---|
| A1 | Every N-case (N1 … N33, N31a–c), **F-N1 … F-N30** and **CE-1 … CE-12** flagged; every P-case (P1 … P9) and **F-P1 … F-P10** allowed; L1–L8 hold | `CommunicationDependencyScanTest` output; RED and GREEN records; `php -v`, `php -m` per run |
| A2 | C0b2R-1 … 5 each closed by its named test; C0b2R-6 residue documented | matrix §6 against test names |
| A3 | All 67 earlier planted cases still flagged | mapping table in the RED record |
| A4 | Planted faults against the real tree (Domain, Application, Infrastructure, `.md`, `.sql`) flagged; controls allowed; tree clean after | fault files with sources and HEAD |
| A5 | Parse and PCRE errors are violations | N16, N17 |
| A6 | No new Architecture failure, compared **by test name** with the baseline; context map OK; knowledge-lint OK | name diff; outputs |
| A7 | The guide no longer states anything the guard does not do | review |

**C-1b:**
| # | Criterion | Evidence |
|---|---|---|
| B1 | D-1 … D-20 each proven by a behavioural test | test output; matrix |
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
**Plan approval is not an implementation GO.** Sequence: **D-551 (done); the C-1a GO** → C-1a (strict TDD first) → review and acceptance → **GO for C-1b** → C-1b review and acceptance. No push; no cleanup. **The rulings below are not plan approval.**

| # | Question | Recommendation / ruling |
|---|---|---|
| **Q-C1-1** | Name resolution: php-parser `NameResolver` (the repository's established mechanism, built on PHP's tokenizer) or a hand-written `token_get_all` resolver. **D-549's wording ("PHP's tokenizer") needs the Principal's ruling**; php-parser's lexer is built on `PhpToken::tokenize()` | **Ruled by the Principal's reviewer (2026-12-10), confirmed in the review of Rev 2.3: use the existing `nikic/php-parser` and `NameResolver`; no second hand-written mechanism; the function/constant gap corrected and tested first (§5.1a)** |
| **Q-C1-2** | The consumer allowlist is checked against `published-language.json` (A-3) rather than kept as an independent list of "published" types | **Ruled and confirmed (review of Rev 2.3): `published-language.json` is the single publication authority; the consumer allowlist starts empty** |
| **Q-C1-3** | A new `CommunicationDependencyScan` rather than extending `MembershipSourceScan` | **Ruled and confirmed (review of Rev 2.3): a new `CommunicationDependencyScan`; `MembershipSourceScan` is not modified** |
| **Q-C1-4** | The guide correction (the allowlist is a C-1 obligation) is made in C-1a's commit, where the allowlist becomes enforced | **Ruled and confirmed (review of Rev 2.3): corrected in the C-1a commit, distinguishing C-0's behaviour from C-1a's enforcement** |
| **Q-C1-5** | `SendSnapshot` records other contexts' answers only as Communication-owned `AnswerEvidence` (source, label, `rule`, nullable `closedThrough` and its unit — §8.4), with no K-7 predicate in C-1b | **Ruled and confirmed (review of Rev 2.3): Communication-owned `AnswerEvidence`; no foreign answer or domain types; no K-7 predicate in C-1b** |
| **Q-C1-6** | May Communication consume **published Platform Infrastructure** types (`RoutedOrganisationConnection`, `NotTheRoutedOrganisation`) — every routed store in the repository uses them — or only Application contracts? C-1 admits none (L3) | **Ruled and confirmed (review of Rev 2.3): deferred until immediately before C-2; neither type is admitted in C-1; reassessed when C-2 demonstrates the need** |
| **Q-C1-7** | **What does closing a series do?** Sources: S-7 §4/§8/AC-3 and ADR §2 item 5 name `CloseSeries` without effects; S-7 Q-13's "queued deliveries continue" governs designation withdrawal only | **Ruled by the Principal (2026-12-10): C-1b implements no Series-closing operation or state; the closing semantics are deferred to C-2.** The recommendation "closing refuses new drafts and sends; queued deliveries continue" is **a recommendation for a future decision, not an approved invariant** |
| **Q-C1-8** | **`PersonRef`'s validation rule** — Communication's `PersonRef` is **K-4's organisation-scoped person reference R** (`MemberOfScope::$personRef`), not Identity's per-(Person, context) `ContextPersonRef`. **Evidence, corrected and completed (C1P22-1):** (1) the format **is stated in an approved design**: the S-3 tactical design approved by D-446 says "R is 32 lower-case hex" (`docs/plans/20261128-1124-s3-organisation-person-record-tactical-design-plan.md`:52) — Rev 2.2 wrongly said it existed only in code; (2) Identity enforces it in its Domain type `OrganisationPersonRef` (`/^[0-9a-f]{32}$/`), returned by `IssueReference`, which D-446 Q-S3-5 a accepted as meeting D-389's "published ports"; Organisation's `IssuedPersonRef` (Domain, not A-3-listed) enforces the same; (3) `MemberOfScope`'s docblock (K-4a.2, D-542) states "R (32 lower-case hex, as Identity issued it)" — but `MemberOfScope` is **not A-3-listed** (§2.3), so it is not yet published language; (4) **against a format check:** Membership's **published** `PersonRef` (`published-language.json`) validates only "non-empty"; D-225 Q-IG-1 (a) declares Identity's `ContextPersonRef` **opaque** (a different reference, but the same principle: consumers do not interpret references); (5) the two generators issue **different** references — `PostgresIssuedReferences` (R, per organisation entry) and `PostgresContextPersonRefs` (per Person and context, D-225) — so "Identity's single issuance rule" was imprecise; (6) no type stating the format is **A-3-published**. **Options:** (a) the Principal adopts "R is 32 lower-case hex" as Communication's check, citing D-446's approved design and D-542's documented contract; (b) Communication treats R as opaque (non-empty, as Membership's published `PersonRef` does; D-225's principle), and "no address in the snapshot" rests on structure alone; (c) Organisation first A-3-lists `MemberOfScope` with the format (C-2's listing, Q-6) and Communication validates against that publication. | **Ruled by the Principal (2026-12-10): option (c), with option (b) until then.** C-1b's `PersonRef` is **opaque and non-empty**; no unpublished Organisation type is imported; no format is inferred from implementation code or docblocks. **A later 32-lower-case-hex check requires all three:** (1) `MemberOfScope` listed in `published-language.json`; (2) Communication explicitly admitted to consume it (`CONSUMER_ALLOWLIST`); (3) **the published contract itself states or structurally constrains the format** — listing the type name alone does not publish its field's format (finding 4) |

| **Q-C1-9** | A Domain denylist of clock, I/O and process functions and classes | **Ruled by the Principal (2026-12-10): YES** — purity enforced by tests; **no-argument** `DateTimeImmutable` construction refused; a Domain method may receive a date value. **Session A's extension (ruled by the Principal in the review of Rev 2.4.4: no date construction in any form):** refuse **every** date construction in the Domain (also `new DateTimeImmutable($s)`, `*_from_format`, `createFromFormat`, subclassing), because a string argument can read the clock and cannot be classified statically; C-1b constructs no dates (τ in epoch µs, d as `Y-m-d`) |
| **Q-C1-10** | **The form of Q-C1-9's rule (C1P242-1):** (i) an **exact allowlist** of the functions the Domain may call (Appendix A — **129 functions since Rev 2.4.8** (`iterator_to_array` and the 8 `ctype_*` removed, Q-C1-12 (a); `is_subclass_of` dropped in Rev 2.4.6), verified; Appendix B gives each one's extension and first PHP version**), everything else refused; or (ii) the named **denylist** of Rev 2.4.2, completed, with anything unlisted passing | **RULED by D-551: (i), 129 functions.** *Recommendation was (i)* — the review showed dozens of unlisted clock, file, network and output functions in the approved extensions; a denylist does not converge (the C-0 lesson); an allowlist fails closed and is shorter. Its cost: a new Domain need for an unlisted function is an explicit, reviewed addition to Appendix A |
| **Q-C1-11** *(the Principal's reviewer recommends (a), 2026-12-11)* | **The date rule, made consistent (C1-3):** (a) **no date class at all in the Domain** (F10 (b)); (b) a `DateTimeImmutable` may be **received** as a parameter and read only by `format()`/`getTimestamp()`; every deriving or mutating method refused | **RULED by D-551: (a)**, with D-20's public-input type allowlist and `final` Domain classes. *Recommendation was (a).* (b) is what the Principal's review allows, but enforcing it needs the guard to know a variable's type: `$at->add()` cannot be told from a Domain method `add()` without type tracking the guard does not have, so (b) would be enforced by name and either flag Domain methods or miss date methods. C-1b needs no date objects (time enters as epoch µs `int`, d as a `Y-m-d` string), so (a) loses nothing. **Its limit, stated honestly (C1P245-3): (a) bans *naming* a date class, not *holding* a date object** — a date can still arrive through an untyped, `mixed` or `object` parameter or property, and `$x->modify()` stays invisible; that is the same limit as (b)'s, reduced because nothing in the Domain can name the type. For C-1b's own code this route is now narrowed by **D-20** (public, non-array typed inputs, no `mixed`/`object`/`iterable`; tested), within its stated limits (FC1-5); closing it fully would need flow-insensitive tracking of date-typed variables (option (c), weaker than full type tracking, closer to the Principal's ruling). (b) or (c) remain possible later, with their own reviewed rule |
| **Q-C1-12** | **Purity of the remaining allowlist (the Principal's reviewer, 2026-12-11), verified by probe:** `iterator_to_array(new It())` ran user code; `ctype_alpha("\xE9")` was true under `de_DE.ISO-8859-1` and false under `C`; `mb_strlen('é')` was 2 under an ISO-8859-1 default and 1 with an explicit `'UTF-8'`; `sprintf('%.1f', 1.5)` gave `1,5` under `de_DE` | **RULED by D-551: (a).** *Recommendation was (a):* remove `iterator_to_array` and the 8 `ctype_*` (allowlist **129**); F10 (i): explicit literal encoding for `mb_*`, literal `sprintf` formats without `%e`/`%f`/`%g`, no `SORT_LOCALE_STRING`; PCRE classes a stated limit. (b) keep 138 and state all of these as limits. C-1b needs none of the removed functions |
| **Q-C1-13** *(Rev 2.4.10)* | **Admit `%e`/`%E`?** Probe (F10 (i), decision package §0.3): both are locale-free under `C`, `de_DE.UTF-8` and `de_DE.ISO-8859-1`, for `sprintf` and `vsprintf`, including argnum and custom padding; `f`/`g`/`G` are not. (a) admit `e` and `E` (exact, case-sensitive), proven at run time by L8; (b) keep them refused (C-1b uses no floats: τ and counts are `int`) | **RULED by D-551: (b) — `%e`/`%E` stay refused** (minimum permitted capability; no demonstrated C-1b need for scientific notation; the locale evidence is accepted but is not a reason to admit). *Session A had recommended (a):* one rule for every conversion ("admitted only when proven locale-free, and re-proven at run time by L8"), which also gives `F`/`h`/`H` the runtime check they lacked. (b) is equally safe; nothing in C-1b needs `e`/`E` |

### 14.0 Scope freeze (A4)
**C-1a is frozen at this Rev 2.4.11 specification (C1-1), as ruled by D-551 (Q-C1-10 (i), Q-C1-11 (a), Q-C1-12 (a), Q-C1-13 (b)):** §5.1 (layer and Domain rules), §5.1a **F1 … F11** (functions and constants; F7 dynamic invocation; F8 approved extensions; F9 string callables; F10 Domain purity — (a) the 129-function allowlist of Appendix A, (i) encoding and locale, (b) no date class, (g) callable positions, (h) class-name strings, (c) `gmdate`/`gmmktime` conditions, (d) refused classes, (e) refused constructs, (f) callable references, (f′) no higher-order callables; F11 callable policy), §5.2 (collection and file predicate), §5.3 (rules 0 … 6 and the order of evaluation), §5.4 (text rules), **§6 (the named closure tests)**, §7's matrix (N1 … N33, N31a–c, F-N1 … F-N30, CE-1 … CE-12, P1 … P9, F-P1 … F-P10, L1 … L8), and Appendices A and B. A later finding goes into **the backlog**, not another plan revision, **unless it is a genuine bypass of the Communication boundary (D-210, ADR §2) or of the Domain-purity policy** — those are fixed through the stated exception process (a reviewed plan amendment), never weakened. **The freeze assumes Q-C1-11 (a). If the Principal chooses (b) or (c) at the GO, F10 (b), F-N30, F-P6, P3/P8 and §8.1 are reopened by a plan amendment (C1P245-4). If the Principal chooses Q-C1-12 (b), Appendices A/B (back to 138), F10 (i), CE-12 and L6/L7 are reopened likewise (FC1-8).** *(F8 still approves `ctype`, which now provides no allowlisted function — harmless.)*

### 14.0a Business capability
The capability this story delivers is **the minimum root-level Newsletter R1 journey**; its traceability table (journey step · owning context · contract · slice · evidence · status) lives on **PBDIGIT-446** (A3). **C-1 delivers architectural protection (C-1a) and the domain foundation (C-1b) — no journey step is complete because of C-1 alone.**

### 14.1 Is a new ADR needed? (finding B)
**No new ADR is required for C-1, and none is created by this plan.** The architectural decision — Communication as a bounded context with these boundaries — is already recorded in `docs/publicdigit/adr/ADR_20261210_1200_Communication_Context_And_Newsletter_R1_Boundaries.md` (ACCEPTED, D-548). C-1 *implements* that decision; its own choices (the guard mechanism, F1–F11, the rulings Q-C1-1 … Q-C1-13) are recorded where the project records approved plan decisions: **the plan itself and a D-number in the decision register at plan approval**. Session A's earlier phrase "write the ADR, then implement" referred to the Principal's general instruction and is withdrawn for C-1. **If the Principal wants an ADR anyway** (e.g. for the guard as a reusable mechanism), it would be an addendum to the existing ADR, proposed and approved as its own item — not created during C-1a and not added to the file allowlist without a decision.

**Assumptions:** the 15 legacy-newsletter classes and 12 models are the complete inventory today (L2 re-verifies); `TenantId` stays in Shared's A-6 list; the retry bound and lease are constructor parameters of the domain (their values are set in C-3).

## 15. Risks
| Risk | Mitigation |
|---|---|
| The parser-based guard rejects legitimate future code | positive controls P1–P9 and F-P1–F-P10; the admission procedure; fail-closed cases documented |
| Inverting existing positive assertions looks like a regression | the RED record classifies every assertion (C1P-3) |
| `AnswerEvidence` diverges from G-1's shapes | K-5/K-7 slots provisional (§8.4) |
| Domain rules and C-3's SQL drift apart | the C-3 link (§8.3) |
| Default deny blocks a needed published Infrastructure type | Q-C1-6 before C-2 |
| A php-parser version change alters resolution | locked v5.9.0; the matrix runs on every change |
| Domain verdicts differ between machines (missing extensions, polyfills) | F8's approved list and L5 fail loudly; `php -v`/`php -m` recorded per run (C1P22-7, finding 5) |
| Clock, I/O or process calls inside approved extensions reach the Domain | F10's allowlist (Q-C1-10 (i)): absent functions are refused |
| The allowlist blocks a legitimate future Domain function | an explicit, reviewed addition to Appendix A with an F-P case |

## 16. Next actions
1. ~~The Principal's decision round~~ — done: D-551. 2. The C-1a GO request (`docs/publicdigit/architecture/reviews/2026-12-11-newsletter-r1-go-requests.md`, GO-1). 3. The **C-1a GO**; C-1a, strict TDD first; review; acceptance. 4. GO for C-1b (D-20 as amended, FC1-5).

## 17. Progress
- [x] Sources inspected (§1); canonical discovery (§2.3, §2.4); classifier R2 (§9)
- [x] Rev 1 written
- [x] Independent read-only review of Rev 1: ACCEPT WITH CONDITIONS (C1P-1 … 12)
- [x] Rev 2
- [x] Short re-check of Rev 2: VERIFIED WITH OBSERVATIONS (C1P2-1 … 6)
- [x] Rev 2.1
- [x] The Principal's review of Rev 2.1: REVISE (PR-A … PR-D); rulings Q-C1-1 … 6
- [x] Rev 2.2
- [x] Independent review of Rev 2.2: ACCEPT WITH CONDITIONS (C1P22-1 … 9)
- [x] Rev 2.3
- [x] The Principal's review of Rev 2.3: REVISE (findings 1–6, A, B); rulings Q-C1-1 … Q-C1-8 recorded (§14)
- [x] Rev 2.4 (Rev 2.3 itself was not independently reviewed)
- [x] Focused independent review of Rev 2.4: ACCEPT WITH CONDITIONS (C1P24-1 … 7)
- [x] Rev 2.4.1
- [x] The Principal's review of Rev 2.4.1: architecture and scope accepted subject to two clarifications; F8 approved; Q-C1-9 YES
- [x] Rev 2.4.2
- [x] Focused review of the Rev 2.4.2 changes: REVISE (C1P242-1 … 10)
- [x] Rev 2.4.3
- [x] Re-check of the Rev 2.4.3 changes: VERIFIED WITH OBSERVATIONS (CHK-1 … 6)
- [x] Rev 2.4.4
- [x] The Principal's review of Rev 2.4.4: architecture and scope accepted; C1-1 … C1-6
- [x] Rev 2.4.5
- [x] Focused review of Rev 2.4.5: REVISE (C1P245-1 … 9)
- [x] Rev 2.4.6
- [x] Re-check of the Rev 2.4.6 fixes: VERIFIED WITH OBSERVATIONS (RC-1 … RC-5)
- [x] Rev 2.4.7
- [x] The Principal's reviewer's final review (2026-12-11); Rev 2.4.8 (Q-C1-12, D-20)
- [ ] Final focused independent review of Rev 2.4.8
- [ ] The Principal's decision round; C-1a GO · implementation (strict TDD first) · review · acceptance
- [ ] C-1b GO · implementation · review · acceptance

- **2026-12-12 — C-1a-r implemented under D-554 (3)** on `communication/pbdigit446-c1a`: `330fe0499` (scan, tests, guide 02), `6c568ffaf` (evidence `revision/`, README §REV). Eight behaviours, each RED (assertion failures, 0 errors) then GREEN: 3, 2, 15, 17, 14, 10, 4 failures; **L9 had no RED against the working scan** (behaviours 1–7 already supplied its coverage) — its failing evidence is a run against the `8700caeff` scan (72 uncovered hits) and planted fault F5 (deviation P2). Scan test 716, boundary 73; Architecture by name: 0 missing, 0 changes. One declared relaxation (bool/float keys → F11 (3)). Interpretations I1–I6 and new limit L-a recorded. Independent review: **ACCEPT WITH CONDITIONS** (C1arR-1 … 6) → guide corrected, `163d1779b`; **for the Principal:** C1arR-1 (close the `IteratorIterator` subclass routes or accept L-a widened), I1/I2 (confirm or narrow), P1/P2 as permanent process deviations, then acceptance of C-1a. **C-1a not yet accepted.**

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

## 21. Traceability of the Principal's review of Rev 2.1 (REVISE)
| Point | Rev 2.2 |
|---|---|
| PR-A function and constant fallback | §5.1a: PHP's runtime rule stated; behaviour of `NameResolver` verified by probe; F1–F7; F-N1 … F-N8, F-P1 … F-P3; residual limit stated |
| PR-A no autoloading, no execution, fail closed | §5.1 (classes) and §5.1a (functions, constants): only `function_exists`/`defined`/reflection on already-loaded definitions; unresolvable → violation |
| PR-B `.blade.php` | §5.2 exact predicate, `.blade.php` checked first and forbidden regardless of content; N31a (with and without PHP), N31b, N31c |
| N10 must be behavioural | unchanged requirement (§7): N10 runs the scan on a fixture where a Membership type is listed and allowlisted, and asserts the violation |
| PR-C1 closing a series | D-1: no approved source defines closing's effects; C-1b implements no closing; Q-C1-7 deferred with a recommendation |
| PR-C2 `PersonRef` format | §8.1, D-5: no approved published source; **stop — Q-C1-8** with options and evidence |
| PR-D recorded RED before code | §7 execution rule; §8.2 |
| Rulings Q-C1-1 … Q-C1-6 | §14, recorded as design directions |
| Q-C1-6 out of C-1's approval | §14 sequence and §16 |

## 22. Traceability of the review of Rev 2.2 (C1P22-1 … C1P22-9)
| Id | Rev 2.3 |
|---|---|
| C1P22-1 (medium) | Q-C1-8: six evidence points — approved S-3 design, Identity's published-port type, `MemberOfScope`'s docblock (not A-3-listed), Membership's non-empty published `PersonRef`, D-225 opaque, two distinct generators; options (a)/(b)/(c); recommendation changed to (c) with (b) until then |
| C1P22-2 (medium) | §5.1a: after rule 0 and rule 3, every function or constant name is decided only by F1–F6; F-N9, F-N10 |
| C1P22-3 (medium) | F-N2 uses a fixture-only namespace, so no shadow function leaks into other tests |
| C1P22-4 | F5 exempts `\true`, `\false`, `\null`; F-P2 |
| C1P22-5 | F1 matches `define` unqualified or resolved, case-insensitive, before F2; F-N3 |
| C1P22-6 | F6: `user` constants allowed outside the Domain whatever their origin — a recorded limit |
| C1P22-7 | residual limit: extension-dependent `isInternal()` (polyfills); `php -m` in the evidence |
| C1P22-8 | §4 aligned with D-1 (no open/closed state in C-1b) |
| C1P22-9 | A1 names F-N1 … F-N10 and F-P1 … F-P3 |

## 23. Traceability of the Principal's review of Rev 2.3 (REVISE)
| Finding | Rev 2.4 |
|---|---|
| 1 named functions at every nesting level | F1 (i): every `Stmt\Function_` anywhere; closures and arrow functions not declarations (verified by probe); F-N11, F-P4 |
| 2 dynamic `define` / dynamic invocation | F1 (iv): any literal string `define`; F7: dynamic invocation fails closed in the Domain, effect stated; F-N12, F-N13 |
| 3 unknown-origin functions | F4: four origins; canonical-prefix test with separator; `eval` → unknown (verified by probe); unknown denied everywhere; F-N14, F-N15, F-N17 |
| 4 published format, not just the type | Q-C1-8 ruling recorded with the three conditions |
| 5 runtime and extensions | F8: approved extension list for the Domain; L5; `php -v`/`php -m` per run; F-N16, F-P5 |
| 6 focused review of the final revision | §14 sequence, §16, §17: a focused review of Rev 2.4; no approval claimed for Rev 2.3 |
| A §16/§17 consistency | corrected |
| B the ADR | §14.1: no new ADR; decisions in the plan and a D-number at approval; an ADR addendum only by separate decision |
| Rulings Q-C1-1 … Q-C1-8 | §14 |

## 24. Traceability of the focused review of Rev 2.4 (C1P24-1 … C1P24-7)
| Id | Rev 2.4.1 |
|---|---|
| C1P24-1 (medium) | F7 structural: every non-`Name` call form, expression class or member name, and the `call_user_func` family by resolved name; F9 literal string callables classified by F4/F8; F-N18, F-N19 |
| C1P24-2 (medium) | F1 (v): `eval` and `include`/`require` forbidden anywhere; F-N20; `eval` removed from the untested list |
| C1P24-3 | F8 extended to classes (`ReflectionClass::getExtensionName()`); stated as an extension gate, not a purity gate; optional denylist Q-C1-9; F-N21, F-P6 |
| C1P24-4 | F4's root is a constructor parameter; temporary roots for F-N15/F-N17; unique guarded fixture names; no repository fixture files |
| C1P24-5 | §8.1, D-1, D-5 restated as ruled; D-19 `PersonRef` opaque and non-empty; B1 D-1 … D-19 |
| C1P24-6 | "F1–F9"; rule 6 points to F8; untested list corrected; §15 updated |
| C1P24-7 | F1 (iv)'s effect on legitimate data stated |

## 25. Traceability of the Principal's review of Rev 2.4.1 (conditional acceptance)
| Item | Rev 2.4.2 |
|---|---|
| Overall architecture and scope | accepted by the Principal, subject to two clarifications (below) |
| F8 extension list | approved (F8) |
| Q-C1-9 = YES (A1) | F10 (a) exact always-refused list; (b) no date construction in the Domain, receiving a value allowed; (c) conditional functions with explicit input; named arguments, unpacking, literal `null` fail closed; F-N22 … F-N24, F-P6, F-P7 |
| Callable policy (A2) | F11: closures, first-class callables, callable arrays, callable strings, function-name strings; ordinary data not flagged; F-N25, F-P8 |
| Capability traceability (A3) | on PBDIGIT-446; §14.0a |
| Scope freeze (A4) | §14.0 |
| Authority (A5) | no code, tests or configuration changed; no GO claimed |

## 26. Traceability of the focused review of Rev 2.4.2 (C1P242-1 … C1P242-10)
| Id | Rev 2.4.3 |
|---|---|
| C1P242-1 (medium) | F10 (a): an exact Domain function allowlist (Appendix A), everything else refused; Q-C1-10; F-N26; L6 |
| C1P242-2 (medium) | F10 (e): shell backtick, `exit`, `echo`, `print`, inline HTML, `global`, superglobals; F-N27 |
| C1P242-3 (medium) | F10 (f): callable references to refused or conditional functions and to `createFromFormat`; F-N28 |
| C1P242-4 (medium) | F10 (b): `*_from_format`, any `createFromFormat` call, `extends DateTime*`; F-N29 |
| C1P242-5 (medium) | F11 (6) narrowed to class-shaped callables in argument position; `[$var, 'm']` stated; vendor class loading in F-N25; F-P9 |
| C1P242-6 | only `gmdate`/`gmmktime`/`checkdate` allowlisted (no `date.timezone` dependence); a null held in a variable stays a stated limit (below) |
| C1P242-7 | `strftime`/`gmstrftime` refused by absence |
| C1P242-8 | "F1–F11"; the order of evaluation; §15, §16 |
| C1P242-9 | Q-C1-9 split: the Principal's ruling, and Session A's extension for confirmation |
| C1P242-10 | `shuffle`, `array_rand`, `str_shuffle` refused by absence; `random` already refused by F8 |

**Stated limits remaining after F10 (i) (CHK-6, rewritten in Rev 2.4.9 — FC1-6):** the locale-dependent `sprintf` conversions, `SORT_LOCALE_STRING`/flag values and the `mb_*` default encoding are **now checked by F10 (i)**. What remains unchecked: `json_encode` of floats follows `serialize_precision`; `pcre.backtrack_limit`/JIT settings can make `preg_*` return `false`; PCRE classes and `/i` without `/u` may follow `LC_CTYPE`; mbstring's substitute character on invalid input; and the error-handler environment for warnings (e.g. `hex2bin` on bad input). None is a clock, I/O or random function; C-1b's guide requires `/u` or explicit ranges, error checks on `preg_*`, and integers rather than floats for time and counts.

**Stated limit (C1P242-6):** `gmdate($format, $t)` with an `?int $t` that is `null` at run time reads the clock; the guard cannot see run-time values. C-1b passes non-nullable `int` timestamps (types enforced by PHP), which closes it in practice.

## Appendix A. The Domain function allowlist (F10 (a); Q-C1-10 (i))
**Exact names; nothing else.** Grouped for reading only; each must exist and belong to an F8-approved extension (L6).
- **Core:** `strlen`, `strcmp`, `strncmp`, `strcasecmp`, `strncasecmp`, `get_class` (with an argument), `is_a` (F10 (h)).
- **Strings (standard):** `str_contains`, `str_starts_with`, `str_ends_with`, `str_pad`, `str_repeat`, `str_replace`, `str_split`, `strtolower`, `strtoupper`, `ucfirst`, `lcfirst`, `ucwords`, `trim`, `ltrim`, `rtrim`, `substr`, `substr_count`, `strpos`, `stripos`, `strrpos`, `strstr`, `strrev`, `strtr`, `sprintf`, `vsprintf`, `number_format`, `implode`, `explode`, `wordwrap`, `bin2hex`, `hex2bin`, `base64_encode`, `base64_decode`, `md5`, `sha1`, `crc32`.
- **Arrays (standard):** `array_map`, `array_filter`, `array_reduce`, `array_values`, `array_keys`, `array_key_exists`, `array_key_first`, `array_key_last`, `array_merge`, `array_combine`, `array_flip`, `array_slice`, `array_search`, `array_unique`, `array_diff`, `array_diff_key`, `array_intersect`, `array_intersect_key`, `array_fill`, `array_fill_keys`, `array_column`, `array_chunk`, `array_pad`, `array_reverse`, `array_sum`, `array_product`, `array_count_values`, `array_is_list`, `in_array`, `count`, `sort`, `rsort`, `usort`, `uasort`, `uksort`, `ksort`, `krsort`, `asort`, `arsort`, `range`, `min`, `max`.
- **Numbers and types (standard):** `abs`, `intdiv`, `round`, `floor`, `ceil`, `fmod`, `intval`, `floatval`, `strval`, `boolval`, `is_int`, `is_string`, `is_bool`, `is_array`, `is_float`, `is_numeric`, `is_null`, `is_object`, `is_iterable`, `is_countable`, `gettype`, `get_debug_type`.
- **Dates (date):** `gmdate`, `gmmktime` (F10 (c) conditions), `checkdate`.
- **pcre:** `preg_match`, `preg_match_all`, `preg_replace`, `preg_replace_callback`, `preg_split`, `preg_quote`, `preg_last_error`, `preg_last_error_msg`.
- **json:** `json_encode`, `json_decode`, `json_validate`.
- **mbstring:** `mb_strlen`, `mb_substr`, `mb_strtolower`, `mb_strtoupper`, `mb_str_pad`, `mb_check_encoding`, `mb_str_split`, `mb_strpos`.

## 27. Traceability of the re-check of Rev 2.4.3 (CHK-1 … CHK-6)
| Id | Rev 2.4.4 |
|---|---|
| CHK-1 (medium) | F-N24 tests the (c) conditions on `gmdate`/`gmmktime` |
| CHK-2 (medium) | `mb_trim` removed; the PHP floor stated in L6 |
| CHK-3 | L6 row |
| CHK-4 | F-N22 and F-N24 relabelled; F-P10 no longer repeats F-P7 |
| CHK-5 | the order names F2–F6 and F9 |
| CHK-6 | hidden-state limit stated |

## 28. Traceability of the Principal's review of Rev 2.4.4 (C1-1 … C1-6)
| Id | Rev 2.4.5 |
|---|---|
| C1-1 scope freeze | §14.0 names the actual frozen specification |
| C1-2 139 vs 140 | verified: **139** (Session A's reports said 140 after removing `mb_trim` — corrected); Appendix B |
| C1-3 date rule vs F-P6 | F10 (b): no date class in the Domain (Q-C1-11 (a)); F-P6 changed, the change recorded; F-N30 |
| C1-4 complete enforcement | CE-1 … CE-9 combined-enforcement tests; L5/L6 runtime |
| C1-5 C-1b consistency | §8.1: no date objects in the Domain |
| C1-6 review of the final revision | a focused independent review of Rev 2.4.5 |

## 32. Traceability of the final focused review of Rev 2.4.8 (FC1-1 … FC1-9)
| Id | Rev 2.4.9 |
|---|---|
| FC1-1 (high) | F10 (f): callable references to every argument-conditioned function refused; CE-12 extended |
| FC1-2 | F10 (i): sort-flag argument rule; CE-12 |
| FC1-3 | F10 (i): the `sprintf` grammar, single-`String_` format, conversions `e E f g G` refused (fail closed; RED probe may admit by amendment); CE-12 |
| FC1-4 | F10 (i): the `encoding` parameter by Reflection, the literal `'UTF-8'`; L7; CE-12 |
| FC1-5 (C-1b) | D-20 testable (declared members, constructors, unions) and its claim narrowed; temporal representation tested in D-5 |
| FC1-6 | the stated-limits paragraph rewritten |
| FC1-7 | the indirect-execution limit sentence (§7) |
| FC1-8 | §14, §14.0 (Q-C1-12 (b) reopen clause; L1 … L7), §14.1, §16 |
| FC1-9 | the decision package §B qualified |

## 33. Traceability of the Principal's review of the decision package (PR6-5, PR6-6)
| Id | Rev 2.4.10 |
|---|---|
| PR6-5 `sprintf` | F10 (i): exact case-sensitive conversion set, unknown conversions refused; probe evidence under `C` and two German locales; Q-C1-13 (`e`/`E`) presented, not silently admitted; L8; CE-12 |
| PR6-6 generic arrays; honest claims; detections | D-20: a type allowlist for public inputs, `final` Domain classes, typed variadics; the claim matched to the test; CE-12 negative cases assert the reported rule |
| RV6-4, 7, 8, 9, 10 (independent review of Rev 2.4.10) | the D-20 type allowlist and `final`; references to package §0.3; D-5 feasibility; L8 in the freeze clause; flags listed and `l` refused |
| Q-C1-10 inventory | re-verified 2026-12-11 at `c6fb81829`: Appendix A = 129 distinct names, Appendix B = 129 active rows; L6 binds the tests to Appendix B at run time (no test exists before the C-1a GO) |


## 34. Rev 2.4.12 — the C-1a revision after D-553 (proposed; rulings Q-C1-14 … Q-C1-17)
**Why.** D-553 (3): C-1a is not accepted until the guard enforces the restriction, not merely passes its suite. The independent review of C-1a and its focused re-check (evidence `docs/publicdigit/communication/evidence/2026-12-11-pbdigit446-c1a/` §R) found Domain routes that execute a callable chosen at run time. **Facts verified by probe** (PHP 8.5.11; Reflection over every internal class of the F8-approved extensions, inherited methods excluded): the methods with a `callable`/`Closure` parameter are `ArrayIterator::uasort/uksort`, `ArrayObject::uasort/uksort`, `CallbackFilterIterator::__construct`, `RecursiveCallbackFilterIterator::__construct`, `Closure::bind`, `Closure::fromCallable`, `Fiber::__construct`; `RecursiveArrayIterator` inherits `uasort`/`uksort` from `ArrayIterator`. `Closure::call()` and `Closure::__invoke()` take no callable — they run the receiver itself. `Illuminate\Support\php_binary` exists; `Illuminate\Support\collect` does not.

**34.1 Already implemented on the C-1a branch (recorded here so plan and code agree; ratified by Q-C1-17):**
- **C1aR-1 — keyed callable arrays (F11 (3)).** A 2-element array literal is read in PHP's index order: keys `0` and `1`, implicit, integer literals (any base) or decimal-integer string literals, in any order. A computed key next to a string item is refused (F7). Non-integer string keys and duplicates within two items are data (PHP does not call them).
- **C1aR-5 — refused method names (F10 (f)).** `createFromFormat`/`fromCallable` in a callable string or array are refused whatever the class part looks like.
- **C1aR-4 — rule 0, PHP outside the three layers.** A `.php` file under `app/Contexts/Communication/` that is not in `Domain/`, `Application/` or `Infrastructure/` (including the context root) is a violation. Non-PHP files there keep the text rules only. *(The implementer had given such files Application-like rules; that was not fail closed.)*

**34.2 Proposed — C1aR-2: internal APIs that invoke a callable (Q-C1-14).**
- **F10 (d) by ancestry.** A class-like name is refused if it, **or any of its ancestors or interfaces** (`class_parents`/`class_implements` on an already-loaded internal class; no autoload), is in F10 (d). **Add `Fiber`.** This catches `RecursiveArrayIterator` (child of `ArrayIterator`) and any future internal subclass.
- **New F10 (j) — closure and sort method names.** In a Domain file, a method call — instance, nullsafe or static, **whatever the receiver** — named `__invoke`, `call`, `bind`, `bindTo`, `uasort` or `uksort` (case-insensitive), and any callable reference to such a method, is a violation. **Why by name:** the receiver's type is not known statically (the F10 (b) reasoning for date methods). **Effect on legitimate code:** a Domain class cannot call a method by one of these six names, even its own (rename it). Declaring one is not refused; only calling it is.
- **New L9 — the inventory cannot drift.** By Reflection over every internal class of the F8-approved extensions, **including inherited methods**, every method with a `callable` or `Closure` parameter must be covered by F10 (d) (its class or an ancestor is refused), F10 (j) (its name), or the explicit F10 (a)/(g) callable-position rules. Today the admission list for any other route is empty. A new PHP version that adds such a method fails L9, naming it.
- **Residual limit (stated):** an object received through a port may run code it was built with. That code belongs to the object's own implementation (FC1-7, unchanged).
- **Cases:** CE-13 `new \Fiber($f)`; `$fb->start()` after a received `\Fiber $fb` (the type is refused); `(new \RecursiveArrayIterator($a))->uasort($f)`; `$it->uksort($f)` with an untyped `$it` (F10 (j)); `$f->__invoke(1)`; `$f->call($this)`; `\Closure::bind($f, null)`; `$f->bindTo($o)`; `[$f, '__invoke']`; `'Closure::bind'` → violations. **Control:** `array_map(fn ($x) => $x, $xs)` still allowed.

**34.3 Proposed — C1aR-3: class names supplied at run time to a callable (Q-C1-15).** In a Domain file, **in every callable position F10 (g) governs**, the class part of a callable array or `'X::m'` string must be one of:
- `$this`;
- `self::class` or `static::class`;
- `X::class` with X allowed in the Domain;
- a string literal that resolves, without autoload, to an allowed class — a Communication Domain or Shared Domain (A-6) class, or an F8-approved internal class not refused by F10 (d).

Anything else is a violation: `[$var, 'm']` with `$var` not `$this` (**reverses** F11's earlier allowance there), an unresolvable string, or an alias-like string without a backslash (`'Date::now'`, `['DB', 'select']` — Laravel's default facade aliases resolve such names at run time). **Outside callable positions, F11 (6) is unchanged** (plain data stays data). **Effect on legitimate code:** a Domain callback on another object is written as a closure (`fn ($x) => $obj->m($x)`), not `[$obj, 'm']`.
- **Cases:** CE-14 `array_map([$c, 'find'], $xs)` with `$c` concatenated; `array_map('Date::now', $xs)`; `array_map(['DB', 'select'], $xs)`; `usort($xs, 'Str::upper')`; `array_map([$obj, 'm'], $xs)` → violations. **Controls:** F-P8 (`[self::class, 'compare']`, `[$this, 'normalise']`, `'App\\Contexts\\Communication\\Domain\\Newsletter\\Issue::compare'`) still allowed.

**34.4 Proposed — C1aR2-1: callable-shaped arrays passed as plain arguments (Q-C1-16).** In a Domain file, a call argument that is an array literal containing a **class-like string literal item** (it contains `\`, names a loaded class, or starts with `App\`) **and** any of the following is a violation:
- a duplicate literal key;
- a spread item;
- an interpolated or concatenated string item.

PHP can still call such an array (e.g. `[0 => 'x', 0 => 'X', 1 => 'm']`, verified by the re-check), and the scan cannot read it as a 2-element literal. **Effect on legitimate code:** none expected: such arrays are not data shapes the Domain needs.
- **Cases:** CE-15 `$o->run([0 => 'x', 0 => 'DateTimeImmutable', 1 => 'createFromFormat'])`; `$o->run([...['DateTimeImmutable'], 'createFromFormat'])`; `$o->run(['DateTimeImmutable', "create{$y}"])` → violations. **Controls:** `$o->run([...$a, ...$b])` and `in_array($x, ['a', 'b'])` (no class-like item) still allowed.
- **Recommendation:** adopt. The risk is low, because running such an array needs a 34.2 or 34.3 route, which those rules close; but the rule is cheap and fails closed.

**34.5 Corrections of fact (no ruling needed).**
- **P9 / F-P1** listed `\sprintf()` without arguments as allowed, while F10 (i) requires a literal format. **F10 (i) stands;** the positive cases use a literal format.
- **N33 / F-N4** named `Illuminate\Support\collect`, which does not exist in `laravel/framework` 12 (the global `collect` does). Each ID now has **two cases under the same name, as on the branch**: `Illuminate\Support\php_binary` (vendor origin, "F4 (2)") and the non-existent `collect` ("F4", unresolvable).

**34.6 Questions for the Principal.**
- **Q-C1-14 (C1aR-2):** (a) adopt §34.2 — **recommended**; (b) adopt F10 (d) by ancestry and `Fiber` only, recording the method-name routes as limits; (c) record all of them as limits.
- **Q-C1-15 (C1aR-3):** (a) adopt §34.3 — **recommended**; (b) record it as a limit.
- **Q-C1-16 (C1aR2-1):** (a) adopt §34.4 — **recommended**; (b) record it as a limit.
- **Q-C1-17:** ratify §34.1 (keyed arrays, refused method names, rule 0 for unlayered PHP) — **recommended**.

**34.7 The revision slice C-1a-r (after the rulings and a separate GO).**
- **Where:** the same branch `communication/pbdigit446-c1a` and worktree, from `8700caeff`.
- **Files:** `tests/Architecture/Support/CommunicationDependencyScan.php`, `tests/Architecture/CommunicationDependencyScanTest.php`, guide 02, the C-1a evidence folder (a new `revision/` subfolder), and this plan's progress. Nothing else.
- **TDD:** strict, under PR-D. Record a RED of the CE-13 … CE-15 cases and L9 against `8700caeff` (expected: each "not detected"), then the minimum GREEN. The 641 existing cases and the 73 boundary cases are kept and compared by name. Faults are planted in scratch copies (e.g. drop the ancestry walk; drop one F10 (j) name; restore `[$var, 'm']`). Then the Architecture suite is compared by name with the baseline.
- **Closure:** an independent review, then the Principal's acceptance of C-1a as a whole (D-553 (3)).
- **Out of scope:** C-1b and every other slice.


**34.8 Rev 2.4.13 — the independent review of Rev 2.4.12 (REVISE, R2412-1 … 8), applied.** The reviewer's facts were verified by its probes (PHP 8.5.11, against the branch at `8700caeff`). Agreed in full, no disagreement. **These amendments supersede §34.2 … §34.7 where they differ.**
- **R2412-1 (blocker) — SPL `unserialize` (Q-C1-18).** `(new \SplDoublyLinkedList())->unserialize($data)` and `SplObjectStorage::unserialize` (legacy `x:` format; inherited by `SplQueue`/`SplStack` through `SplDoublyLinkedList`) autoload a class named in data and run its `__wakeup`. The branch scan allows this today; the `unserialize()` function is refused only because it is absent from Appendix A. **Proposed (both, defence in depth):**
  - add `SplDoublyLinkedList` and `SplObjectStorage` to F10 (d); the ancestry walk extends this to `SplQueue`, `SplStack` and future subclasses;
  - add `unserialize`, `__unserialize` and `__wakeup` to F10 (j) (method calls by name, whatever the receiver; callable references too).

  **Effect on legitimate code:** C-1b uses none of these classes or methods.
  **Cases (CE-16):**
  - `new \SplDoublyLinkedList()`, `new \SplObjectStorage()`, `new \SplQueue()` → F10 (d);
  - `$x->unserialize($d)` on an untyped `$x`, `$x->__wakeup()` → F10 (j).
- **R2412-2 — `IteratorIterator`'s class-name argument (Q-C1-18).** `new \IteratorIterator($aggregate, 'Some\Runtime\Klass')` autoloads the named class (the F10 (h) capability, C1P245-8). **Proposed F10 (h′):** in a Domain file, the second argument of `new \IteratorIterator(...)` (and of any internal constructor whose parameter, found by Reflection, is named `class` or ends in `Class` — today only this one outside already-refused classes) is allowed only when **absent** or an allowed `X::class`. A string, a variable, a named or spread argument there is a violation. **Cases (CE-17):**
  - `new \IteratorIterator($this, 'X\Y')`, `new \IteratorIterator($this, $c)`, `new \IteratorIterator(...$a)` → violations;
  - `new \IteratorIterator($it)` → allowed.
- **R2412-3 — L9 redefined (computed, pinned).** L9 enumerates **every class and interface of the F8-approved extensions, including inherited methods**, and collects the methods that have:
  - (i) a parameter typed `callable` or `Closure`;
  - (ii) a `string` parameter named `class` or ending in `Class`;
  - (iii) the name `unserialize`/`__unserialize`, on a class implementing `Serializable`, or `__wakeup`.

  For each hit, **covered** is the computed predicate below; it is true when any one of its parts holds:
  - the class, an ancestor or an interface is in F10 (d);
  - the method name is in F10 (j) or in the refused names of F10 (f) (`createFromFormat`, `fromCallable`);
  - it is the F10 (h′) constructor.

  Every hit must be covered; **the expected hit set is pinned in the test**. A new hit fails L9 and names itself, and so does a removed coverage entry. **Stated limit:** L9 cannot see callbacks or class names that Reflection does not type (untyped parameters); the reviewer's heuristic found none today.
- **R2412-4 — §34.3 made precise.**
  - (a) "Resolves to an allowed class" is decided by the **existing namespace classification** (`classVerdict`: Communication Domain, Shared Domain (A-6), F8-approved internal not refused by F10 (d)), **not by class existence**. F-P8's `…\Newsletter\Issue::compare` therefore stays allowed before C-1b exists.
  - (b) **Every other first-element shape is a violation in a callable position**: a property fetch (`[$this->repo, 'find']`), a `new` expression (`[new Issue(), 'find']`), a method-call result, a variable other than `$this`. Each is a named case (CE-14).
  - (c) `parent::class` is **allowed** (it names an ancestor; the ancestry rule applies) — stated, with a case.
  - (d) The F10 (f)/(j) refused-name check applies to the method part **of every first-element shape, and in plain arguments as well as callable positions**: `$o->run([$this->c, '__invoke'])` is a violation.
  - (e) The method part must be a **plain identifier** (`^[A-Za-z_][A-Za-z0-9_]*$`). `[$this, 'parent::m']`, which PHP 8.5 still dispatches, is a violation.
- **R2412-5 — §34.4 made precise; it is defence in depth, not "fail closed".**
  - "Duplicate key" means duplicate **after PHP's key normalisation**: int literals; decimal-integer strings → int; `true`/`false` → 1/0; float literals → truncated int; `null` → `""`. So `[false => …, true => …]` is read as keys 0 and 1, and C1aR-1's index reading uses the same normalisation (a callable array, classified by F11 (3)).
  - "Class-like" includes **alias-like strings** (no backslash, e.g. `'DB'`), consistent with §34.3: `[0 => 'x', 0 => 'DB', 1 => 'select']` is a violation.
  - **Stated limit:** the rule sees array **literals written as call arguments** only. An array held in a variable or constant and passed later is not seen; running it still needs a callable position (refused by §34.3) or a C1aR-2 route (refused by §34.2 and §34.8).
- **R2412-6 — residual limits completed (recorded, not closed):**
  - **untyped received objects:** a refused-class object received *untyped* (e.g. an untyped `$fb` that is a `Fiber`, calling `->start()`) is not seen. That is FC1-7, indirect execution through received objects; only the typed form is refused.
  - **dispatch outside the Domain:** `[static::class, …]` and `$this` may dispatch to subclasses defined outside the Domain. C-1b's Domain classes are `final` (Rule 10, already required by §8), which closes this for Communication-owned classes.
  - **Shared Domain:** Shared Domain classes are not walked for ancestry (A-6 governs Shared).
- **R2412-7 — corrections aligned with the branch:** the N33/F-N4 rows and §34.5 now describe the branch's two-cases-per-ID form. P9 uses `\sprintf('%s', $x)` and F-P1 `sprintf('%d', 1)`, as on the branch.
- **R2412-8 — §34.7 tightened (supersedes its TDD paragraph).** The revision slice C-1a-r records **one RED per behaviour, in this order, each run and recorded before its GREEN** (PR-D; mindful of D-553 (2)):
  1. the F10 (d) ancestry walk;
  2. `Fiber`;
  3. the F10 (j) names (C1aR-2);
  4. §34.3 (C1aR-3, R2412-4);
  5. §34.4 (C1aR2-1, R2412-5);
  6. R2412-1 (SPL `unserialize`);
  7. R2412-2 (F10 (h′));
  8. L9.

  **Planted faults** (scratch copies only):
  - drop the ancestry walk;
  - drop one F10 (j) name;
  - restore `[$var, 'm']`;
  - drop the §34.4 key normalisation;
  - drop one L9 coverage entry (L9 must fail, naming the method).

  **Positive controls:** declaring a method named `__invoke` or `call` in a Domain class is allowed (only calling is refused); `new \IteratorIterator($it)` is allowed.

  **RED record:** **no existing assertion is inverted.** No positive case asserts `[$var, 'm']` (verified by the reviewer).
- **§34.6 updated:**
  - **Q-C1-14 (a)** now says explicitly that **the Principal accepts F10 (j) refusing calls to the Domain's own methods named `__invoke`, `call`, `bind`, `bindTo`, `uasort`, `uksort`** (and, under Q-C1-18, `unserialize`, `__unserialize`, `__wakeup`).
  - **New Q-C1-18 (R2412-1, R2412-2):** (a) adopt the SPL additions to F10 (d) and F10 (j), and F10 (h′) — **recommended**; (b) adopt F10 (d) only; (c) record both routes as limits.
  - **Recommendations:** Q-C1-14 (a), Q-C1-15 (a), Q-C1-16 (a), Q-C1-17 ratify, Q-C1-18 (a).


**34.9 Rev 2.4.14 — focused re-check of Rev 2.4.13 (ACCEPT WITH CONDITIONS, R2413-1 … 4), applied editorially.** No further review is required if the edits stay within the remedies (the reviewer). **These amendments supersede §34.8 where they differ.**
- **R2413-1 — L9 (ii) wording.** "A `string` parameter" now reads **"a parameter whose type admits `string` (plain, nullable or union)"**. Verified fact: `IteratorIterator::__construct`'s `$class` is `?string`. **The pinned hits of (ii) are:**
  - `IteratorIterator::__construct`, covered by F10 (h′);
  - `ArrayObject::__construct` and `ArrayObject::setIteratorClass`, covered by F10 (d);
  - the `SplFileInfo` family, covered by F10 (d).
- **R2413-3 — L9 (iii) simplified.** A hit is **any method of an approved-extension class whose name is one of F10 (j)'s serialisation names** (`unserialize`, `__unserialize`, `__wakeup`). Every such hit is covered by (j) by name. The pinned set is large (every `Exception`/`Error` class declares `__wakeup`), which is accepted and stated.
- **R2413-2 — the key-normalisation relaxation is declared.**
  - **Today on the branch:** a bool or float key next to a string item fails closed as F7 (no test asserts it).
  - **Under §34.8 R2412-5:** such keys are normalised (bool → 0/1, float → truncated int) and classified as a callable array by F11 (3). **That is a deliberate relaxation of a fail-closed refusal into classification**; it is recorded under **Q-C1-16**.
  - **Constant-expression keys** (`self::K =>`, `\PHP_INT_SIZE - 8 =>`) **stay F7, explicitly**.
  - **New cases (CE-18):**
    - `array_map([false => 'DateTimeImmutable', true => 'createFromFormat'], $xs)` → F10 (f), by F11 (3);
    - `array_map([0.0 => 'DateTimeImmutable', 1.0 => 'createFromFormat'], $xs)` → F10 (f);
    - `array_map([self::K => 'DateTimeImmutable', 1 => 'createFromFormat'], $xs)` → F7.
  - The C-1a-r RED record lists this change of an existing behaviour (relaxed: bool/float keys; kept: constant expressions).
- **R2413-4 — the questions.**
  - The status line names Q-C1-14 … Q-C1-18.
  - **Q-C1-15 (a)** also states that §34.8 R2412-4 (d) and (e) **tighten C1aR-5's implemented behaviour**:
    - the refused method names are checked in plain arguments, for every first-element shape;
    - the method part must be a plain identifier.
  - **Q-C1-16 (a)** includes the key-normalisation relaxation and CE-18.
  - Together, Q-C1-14 … Q-C1-18 cover every decision the Principal must make (the reviewer).

## 35. Rev 2.4.15 — the follow-up slice C-1a-f after D-555 (proposed; planning only)

**Status of this section:** PROPOSED for independent review. D-555 ruled the dispositions. **No implementation is authorised:** C-1a-f needs its own GO. C-1a stays **not accepted** (D-555 (5)).

**35.1 Baseline (verified read-only, 2026-12-12).**
- **Branch:** `communication/pbdigit446-c1a` at `163d1779b`.
- **Base implementation:** C-1a-r `330fe0499`, `6c568ffaf`.
- **Test baseline:** scan test OK 716; boundary OK 73; Architecture suite 1347 tests, 72 environmental `fe_sendauth` errors, 1 skipped. That is a baseline, **not a clean full suite**.
- **PHP:** 8.5.11.
- **Current verdicts,** probed with `scanSource` on a virtual Domain path (`app/Contexts/Communication/Domain/Newsletter/Probe.php`):

| Probe | Today |
|---|---|
| `final class P extends \IteratorIterator {}` | allowed (0) |
| `… extends \IteratorIterator` with `parent::__construct($i, $c)` | allowed (0) |
| `new class($i, $c) extends \IteratorIterator {}` | allowed (0) |
| `… extends \FilterIterator` calling `\IteratorIterator::__construct($i, $c)` | allowed (0) — **fourth route; at runtime it autoloads `$c`** (verified: the autoloader was asked for `Some\Runtime\Name`) |
| `implode(' ', [$this->first, 'von Neumann'])` | refused (C1aR-3 method part) |
| `$o->run([$this, 'parent::m'])` | refused (C1aR-3 method part) |
| `$o->run(['Draft', ...$more])`, `$o->run(['Issue', "sent {$n}"])` | refused (C1aR2-1) |
| `$o->run(['DB', ...$more])`, `$o->run(['DB', "{$n}"])` | refused (C1aR2-1) |
| `new \ReflectionClass($c)` | refused (F8, F10 (h′)) |

**35.2 Disagreement with the reviewer's wording (recorded; the Principal ruled per D-555).**
- **I1:** "restrict to callable positions" would drop the plain-argument check. A Domain array passed as a plain argument can still be invoked by a caller outside the Domain, which is the reason C1aR-5 checks plain arguments. D-555 (2) therefore narrows by **content**: refuse `::` only. That is the "explicitly justified class/method-resolution form" the reviewer allows.
- **I2:** the reviewer's own examples cannot be separated from the alias risk (`['DB', ...$m]`) by **position**. They are separated by **resolvability**: D-555 (3).
- **C1arR-1:** the reviewer listed three routes; a fourth exists (35.1). Closing only three would leave it open, so D-555 (1) refuses `extends` of the whole set.

**35.3 Rules (exact Domain syntax refused, and why).**
- **F10 (k) — new (C1arR-1).**
  - **Refused:** a `Stmt\Class_` in the Domain (named, or anonymous via `new class(…) extends X`) whose resolved `extends` name, lower-cased, is in **S_k**.
  - **S_k** = the internal classes that are allowed by the scan today and that are, or descend from, an internal class whose **own** constructor has a parameter satisfying `isClassNameParameter` (F10 (h′)'s predicate). S_k is computed by Reflection and **pinned** (a ratchet, like L9).
  - **Today S_k** = `IteratorIterator`, `AppendIterator`, `CachingIterator`, `FilterIterator`, `InfiniteIterator`, `LimitIterator`, `NoRewindIterator`, `ParentIterator`, `RecursiveCachingIterator`, `RecursiveFilterIterator`, `RecursiveRegexIterator`, `RegexIterator`.
  - **Already refused, so not in S_k:**
    - by F10 (d): `CallbackFilterIterator`, `RecursiveCallbackFilterIterator`, `ArrayObject`;
    - by F8: the `Reflection*` classes.
  - **Why the whole set:** any subclass can call `\IteratorIterator::__construct(…)` on itself, and an inheriting subclass exposes the constructor to every caller.
  - **Not refused:** `new` of these classes. That stays governed by F10 (h′): `new \LimitIterator($it, 0, 5)` and `new \IteratorIterator($it)` remain allowed. Implementing interfaces such as `\IteratorAggregate` also stays allowed.
  - **Message:** `F10 (k): class `<name>` extends `<parent>`, an internal class whose constructor takes a class name (a runtime class name would be autoloaded)`.
- **I1 narrowed (C1aR-3 method part, plain arguments).**
  - **Outside callable positions:** for an object, class or class-like first element, the method part is refused only if it contains `::`.
  - **Callable positions (F10 (g)):** unchanged — the method part must be a plain identifier.
  - **Unchanged:** F10 (f) and F10 (j) refused names (D-554), F11 (3), and key normalisation (§34.4, CE-18).
- **I2 narrowed (C1aR2-1 "class-like").**
  - **Before:** the alias-like criterion was "a capitalised identifier without a backslash".
  - **After:** it becomes **resolvable**. Case-insensitively, the string is any of:
    - (i) a key of `Illuminate\Support\Facades\Facade::defaultAliases()`;
    - (ii) a literal key of the `aliases` array in `config/app.php`, read by php-parser and **never executed**;
    - (iii) a key of `extra.laravel.aliases` in `vendor/composer/installed.json` (today `Socialite`, `Excel`);
    - (iv) a name that the registered Composer `ClassLoader::findFile()` locates (no include, no autoload).
  - **Still class-like:** the existing `classLike()` criteria — `\`, a loaded class-like, `App\`.
  - **Tightening:** lower-case alias spellings (`'db'`) were allowed before and are refused after.

**35.4 Test matrix (new tests in `CommunicationDependencyScanTest`; ✗ = refused, ✓ = allowed; "RED" = fails on `163d1779b` by assertion, 0 errors).**

| ID | Domain source | Expect | On base |
|---|---|---|---|
| K-1 | `final class P extends \IteratorIterator {}` | ✗ F10 (k) | RED |
| K-2 | `… extends \IteratorIterator { __construct(\Iterator $i, string $c) { parent::__construct($i, $c); } }` | ✗ F10 (k) | RED |
| K-3 | `return new class($i, $c) extends \IteratorIterator {};` | ✗ F10 (k) | RED |
| K-4 | `… extends \FilterIterator { … \IteratorIterator::__construct($i, $c); … }` | ✗ F10 (k) | RED |
| K-5 | `use IteratorIterator as It; final class P extends It {}` | ✗ F10 (k) | RED |
| K-6 | `final class P extends \LimitIterator {}` | ✗ F10 (k) | RED |
| K-P | the computed S_k equals the pinned list (PHP 8.5.11); new and missing names are reported | pinned | RED (rule absent) |
| KC-1 | `new \IteratorIterator($it)` | ✓ | pass (control) |
| KC-2 | `new \LimitIterator($it, 0, 5)` | ✓ | pass (control) |
| KC-3 | `final class P extends Base {}` (own Domain abstract class) | ✓ | pass (control) |
| KC-4 | `final class P implements \IteratorAggregate { … }` | ✓ | pass (control) |
| I1-1 | `implode(' ', [$this->first, 'von Neumann'])` | ✓ | RED |
| I1-2 | `in_array($x, [$a, 'n/a'], true)` | ✓ | RED |
| I1-3 | `$o->run([$this, 'parent::m'])` | ✗ C1aR-3 | pass (pin) |
| I1-4 | `$o->run([$this, 'Other\X::m'])` | ✗ C1aR-3 | pass (pin) |
| I1-5 | `$o->run([1 => 'parent::m', 0 => $this])` | ✗ C1aR-3 | pass (pin) |
| I1-6 | `array_map([$this, 'von Neumann'], $xs)` (callable position) | ✗ | pass (pin) |
| I1-7 | `$o->run([$this, 'call'])` | ✗ F10 (j) (D-554) | pass (pin) |
| I2-1 | `$o->run(['Draft', ...$more])` | ✓ | RED |
| I2-2 | `$o->run(['Issue', "sent {$n}"])` | ✓ | RED |
| I2-3 | `$o->run(['DB', ...$more])` | ✗ C1aR2-1 | pass (pin) |
| I2-4 | `$o->run(['DB', "{$n}"])` | ✗ C1aR2-1 | pass (pin) |
| I2-5 | `$o->run(['Excel', ...$m])` (package alias) | ✗ C1aR2-1 | pass (pin) |
| I2-6 | `$o->run(['ProbeGlobal', ...$m])`, with a test-local Composer `ClassLoader` classmap entry (never loaded) | ✗ C1aR2-1 | RED |
| I2-7 | `$o->run(['db', ...$m])` (lower-case alias) | ✗ C1aR2-1 | RED (tightening) |
| I2-8 | `$o->run([0 => 'x', 0 => 'Draft', 1 => 'select'])` | ✓ (not resolvable) | RED |
| I2-9 | `$o->run([0 => 'x', 0 => 'DB', 1 => 'select'])` (existing §34.4 case) | ✗ | pass (existing) |

- **"pin" rows:** characterisation tests written before the change. They pass on the base and must keep passing. **They are not counted as REDs.**
- **Changed assertions:** any existing test that asserts the old I1/I2 refusals for ordinary data is listed in the RED record **before** it is changed. No assertion is inverted silently.

**35.5 Implementation sequence (strict TDD, one RED per behaviour, in this order, each recorded before its GREEN).**
1. **B1 — F10 (k):** K-1 … K-6 and K-P RED → GREEN; KC-1 … KC-4 stay green.
2. **B2 — I1:** I1-1 and I1-2 RED → GREEN; I1-3 … I1-7 stay green.
3. **B3 — I2:** I2-1, I2-2, I2-6, I2-7 and I2-8 RED → GREEN; I2-3, I2-4, I2-5 and I2-9 stay green.

**For each RED, record:**
- the exact command — `php -d memory_limit=-1 vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php --filter '<regex>' tests/Architecture/CommunicationDependencyScanTest.php`;
- the full output and the exit code;
- the base commit;
- `Failures: n, Errors: 0`.

**What does not count as a behavioural RED:** a runner, fixture, import or environment failure. Then the minimum GREEN, with the output and exit code recorded.

**Planted faults (scratch copies only, loaded before the autoloader):**

| Fault | Expected failure |
|---|---|
| FK-1: F10 (k) checks only the direct `IteratorIterator` | K-4, K-6 |
| FK-2: anonymous classes skipped | K-3 |
| FI-1: drop the `::` check in plain arguments | I1-3, I1-4, I1-5 |
| FA-1: drop the `installed.json` alias source | I2-5 |
| FA-2: drop the `findFile()` source | I2-6 |
| F0 | control, passes |

**Regression:**
- the full scan test;
- the boundary test (73);
- the Architecture suite compared **by test name** with the C-1a-r baseline: 0 missing; changes only the listed ones;
- the 72 environmental errors reported as baseline, not as green.

**35.6 File allowlist (worktree `nrna1-pbdigit446-c1a`, branch `communication/pbdigit446-c1a`, base `163d1779b`).**

**May change:**
- `tests/Architecture/Support/CommunicationDependencyScan.php`;
- `tests/Architecture/CommunicationDependencyScanTest.php`;
- `developer_guide/communication/02_c1a_name_resolving_guard.md`;
- `developer_guide/communication/00_index.md` (status only);
- new `docs/publicdigit/communication/evidence/2026-12-11-pbdigit446-c1a/followup/**`, plus a new README section and SHA256SUMS lines in that evidence folder.

**Excluded:**
- `app/**`, `routes/**`, `database/**`, `config/**` (read only, for aliases), `composer.*`, `vendor/**`;
- `tests/Architecture/CommunicationBoundaryTest.php` and every other test;
- `bootstrap/cache/services.php` (restored after runs);
- the main tree.

**Edits are deliberate** (Edit tool), with no rewrite scripts.

**35.7 Dependencies.**
- PHP 8.5.11, for the pinned S_k and L9.
- Laravel's `Facade::defaultAliases()`, which exists: 46 aliases.
- Composer's `ClassLoader::getRegisteredLoaders()` and `findFile()`.
- php-parser, already used.
- No new package. No database.

**35.8 Limitations register (updated).**
- **L-a — CLOSED by F10 (k) once C-1a-f lands.** Until then it stays open.
- **L-b — new:** a parent class outside the Domain is not walked for F10 (k) (A-6 governs Shared; same position as R2412-6). An example is an allowed Shared class that extends a member of S_k.
- **L-c — new:**
  - aliases made by `class_alias()` at runtime in arbitrary code, and autoloaders other than Composer's, are not seen by I2's resolvability test;
  - `findFile()` sees only the loaders registered at scan time.
- **I1 residual:** a data string containing `::` next to an object item in a plain argument stays refused. This is rare, and building the array in a local variable remains the workaround.
- **Pinned to PHP 8.5.x:** L9 and S_k.
- **Unchanged limits:** nested arrays (C1arR-5) and arrays held in variables.
- **Observation, no change:** F10 (j) still refuses `[$x, 'call']`-shaped data in plain arguments. That is the same data/callable tension, but it was ruled by D-554 (Q-C1-14 (a)) and is outside this slice. The Principal may open a backlog item.

**35.9 P1/P2 wording (for the evidence README and the guide; D-555 (4)).**
- **P1:** "After the passing run of behaviour 5, a test literal with a `null` key was removed from an eval test; the output of the first passing run was not retained. The later passing run is the evidence."
- **P2:** "Behaviour 8 (L9) produced no RED against the working scan, because the earlier behaviours had already covered its hits. Its RED evidence is a run against a scratch copy of the base scan `8700caeff` (72 uncovered hits) and the planted fault F5. It is not claimed that all eight behaviours had an individual RED against the working implementation."

**35.10 Acceptance criteria (C-1a-f).**
- **AC-1:** every row of 35.4 holds, on PHP 8.5.11.
- **AC-2:** each of B1–B3 has a recorded behavioural RED (assertion failures, 0 errors, base `163d1779b`) before its GREEN.
- **AC-3:** FK-1, FK-2, FI-1, FA-1 and FA-2 are caught, and F0 passes.
- **AC-4:** the scan and boundary suites pass; the Architecture suite by name has 0 missing tests and changes only those listed; the 72 environmental errors are reported as such.
- **AC-5:** only the 35.6 files change; SHA256SUMS verify; there are no personal paths in the evidence.
- **AC-6:** the guide states F10 (k), the narrowed I1/I2, L-b, L-c and P1/P2; L-a is marked closed.
- **AC-7:** independent review, then the Principal's acceptance of C-1a as a whole (D-555 (5)).

**35.11 Traceability.**

| Finding | Requirement | Tests |
|---|---|---|
| C1arR-1 (three routes) and the fourth route (35.1) | F10 (k) | K-1 … K-6, K-P, KC-1 … 4, FK-1/2 |
| C1arR-2 (I1 over-broad) | I1 narrowed by `::` | I1-1 … 7, FI-1 |
| C1arR-4 (I2 over-broad) | I2 narrowed by resolvability | I2-1 … 9, FA-1/2 |
| C1arR-3 (P1/P2) | permanent deviations | 35.9; no test |
| C1arR-5, C1arR-6 | unchanged limits | 35.8 |

D-555 rules all of these.

**35.12 Rev 2.4.16 — the independent review of Rev 2.4.15 (ACCEPT WITH CONDITIONS, R2415-1 … 9), applied.**
- **Precedence:** these amendments **supersede §35.1 – 35.11 where they differ.**
- **What the reviewer confirmed by probe** (on `163d1779b`, PHP 8.5.11):
  - S_k is exact;
  - all four routes autoload at runtime;
  - calling `__construct` again on a built object throws before any class lookup;
  - the other class-name parameters are already covered (F10 (d), F8, unapproved extensions);
  - `::` is PHP's only scoped-callable marker;
  - no existing negative test depends on the old I1/I2 breadth.
- **R2415-1 — I2-6 reclassified.**
  - **Problem:** on base, `['ProbeGlobal', …]` is already refused (capitalised), so it is not a RED.
  - **New I2-6:** `$o->run(['probe_global', ...$m])`, with a test-local Composer classmap key `probe_global` (never loaded). On base it is allowed, so it is a genuine RED.
  - **Pin I2-6P:** `['ProbeGlobal', ...$m]`, refused before and after.
  - **Fault:** FA-2 must catch I2-6.
- **R2415-2 — K-P is self-contained.**
  - K-P computes S_k by Reflection **inside the test** and compares it with the pinned list.
  - For each member X it scans `final class P extends \X {}` and expects `F10 (k)`.
  - On base it therefore fails by assertion, with 0 errors. It calls no new scan accessor.
- **R2415-3 — every alias source has a row and a fault.**
  - **New rows:**
    - I2-10 `['GeoLocation', ...$m]`, an alias only in `config/app.php`: ✗, pin;
    - I2-11 `['Vite', ...$m]`, an alias only in `defaultAliases()`: ✗, pin.
  - **New faults:**
    - FA-3: drop the `config/app.php` source; must catch I2-10;
    - FA-4: drop `defaultAliases()`; must catch I2-11.
  - **Where the files are read:** `config/app.php` and `vendor/composer/installed.json` are read **from the scan root**, not from the current directory.
  - **Fail closed:** if `aliases` is not a literal array (for example a future `Facade::defaultAliases()->merge([...])`), the scan reports `I2: config/app.php aliases is not a literal array` (row I2-12, scanning a synthetic root).
- **R2415-4 — the trait and closure variant of route 4. Q-C1-19 for the Principal.**
  - **The variant:** a Domain trait or closure that calls `\IteratorIterator::__construct($i, $c)` scans clean today. It autoloads `$c` when a class outside the Domain that extends `IteratorIterator` uses the trait, or binds the closure.
  - **Proposed: Q-C1-19 (a), recommended.** In the Domain, refuse a static call `X::__construct(…)` whose X resolves to a member of S_k: **F10 (k′)**.
    - Behaviour **B1b**, recorded after B1: rows K-7 (trait) and K-8 (closure), both ✗ F10 (k′) and RED.
    - Fault **FK-3** (drop F10 (k′)) must catch them.
    - `parent::__construct` in a Domain class is already refused by F10 (k) through its `extends`.
  - **Option (b):** record the variant under L-b, and correct D-555 (1)'s "all four routes" to state the open variant.
  - **Until the Principal rules,** the plan carries (a).
- **R2415-5 — the predicate to change is named.**
  - The resolvability predicate feeds **only `callableShapedData()`** (C1aR2-1).
  - **`classLike()` (F11 (6)), used by `callableArray()` and `callableClassPart()`, is unchanged.**
  - **Sentinel:** the existing control "C1aR-3 control: plain-argument data keeps F11 (6)" contains `['Date', 'now']`, and `Date` is a default alias. It must stay green.
- **R2415-6 — `findFile()`.**
  - **What it does:** it never includes or autoloads. It does write `missingClasses[...]` on the loader, and an APCu entry if APCu is enabled. This is accepted and stated in L-c.
  - **Case:** the lookup is case-sensitive, matching Composer at runtime. A classmap class loaded later under a different spelling is an L-c residual.
  - **Loaders:** the scan iterates **all** registered loaders, not only the first.
  - **I2-6's test-local `ClassLoader`:** it is created with a non-null vendor directory, so `getRegisteredLoaders()` lists it, and it is unregistered in `finally`.
  - **Environment:** today there is one loader with no PSR-0/PSR-4 fallback directories; it has 38 global classmap keys (polyfills, TCPDF). This is deterministic.
- **R2415-7 — I1 for every first element.** Outside callable positions, `::` in the method part of a two-item callable-shaped array is refused **whatever the first element is**.
  - Consistent with D-555 (2), whose text does not restrict the first element.
  - **New pin I1-8:** `$o->run(['DB', 'Other::m'])` ✗ C1aR-3. Today it is allowed, so it is a **RED**, added to B2.
  - **Data impact:** `['a', 'x::y']` is refused; this is negligible and stated as the I1 residual.
- **R2415-8 — the lower-case row.**
  - F10 (k) compares **lower-cased resolved names**.
  - **New row K-9:** `final class P extends \iteratoriterator {}` ✗ F10 (k), RED.
  - The breadth of F10 (k) (for example `AppendIterator`, `CachingIterator`) is stated and accepted. A pure Domain has no need to subclass them.
- **R2415-9 — the deliverables are completed.**
  - **Risk tier:** **R2** (§9). The paths are unchanged: the scan, the scan test, the guide and the evidence.
  - **C1arR numbering:** checked against the review record. C1arR-3 is the P1/P2 finding (35.11 stands).
  - **Review request:** this section answers the review of Rev 2.4.15. **No further review is needed** if the Principal rules Q-C1-19 (a) or (b) within these remedies.
  - **Manifest:** the plan's revision commits and SHA-256 are recorded in the session log and the CONTEXT entry, never inside the plan itself.
- **Updated sequence and acceptance:**

  | Behaviour | RED rows |
  |---|---|
  | B1 | K-1 … K-6, K-9, K-P |
  | B1b (if Q-C1-19 (a)) | K-7, K-8 |
  | B2 | I1-1, I1-2, I1-8 |
  | B3 | I2-1, I2-2, I2-6, I2-7, I2-8 |

  - **Pins:** I1-3 … I1-7, I2-3, I2-4, I2-5, I2-6P, I2-9, I2-10, I2-11 and the F11 (6) sentinel.
  - **Faults:** FK-1, FK-2, FK-3, FI-1, FA-1, FA-2, FA-3, FA-4, and the control F0.
  - **Acceptance:** AC-2 and AC-3 read accordingly.

## 35.13 Rev 2.4.17 — the narrow follow-up C-1a-g after C1afR-1 (D-557; proposed for a short independent plan review)

**Status:** D-557 ruled C1afR-1 (a) and authorised C-1a-g **after this section's independent review**. C-1a is **not accepted**.

**35.13.1 Baseline (verified 2026-12-13).**
- **Branch:** `communication/pbdigit446-c1a` at `825ad2dba` (C-1a-f: `34ab47b24`, `17760b5f6`; the review follow-up, docs only).
- **Test baseline:** scan OK 755; boundary OK 73. Architecture suite: 1386 tests, 72 environmental errors, 1 skipped.
- **Current verdicts** (`scanSource`, Domain path):

  | Source | Today |
  |---|---|
  | `trait T { function init(\Traversable $i, string $c) { parent::__construct($i, $c); } }` | 0 findings |
  | a closure doing the same inside a parentless Domain class | 0 findings |
  | `trait T { … \IteratorIterator::__construct($i, $c); }` | refused (K-7) |

- **Runtime proof** (C-1a-f review, `followup/review/runtime-probe.txt`): the trait used by an `IteratorIterator` subclass, and closures or arrow functions bound to one, autoload the runtime name.

**35.13.2 The rule F10 (k″).**
- **Refused:** a `StaticCall` (including its first-class-callable form `parent::__construct(...)`) whose method name is `__construct` (case-insensitive) and whose class is `parent`, `self` or `static`, when **either** of these holds:
  - (i) the **nearest enclosing function-like node** is a `Closure` or an `ArrowFunction` (static or not);
  - (ii) the nearest enclosing function-like node is a method of a **trait**.
- **Message:** `F10 (k″): `parent::__construct(…)` inside a closure, arrow function or trait — the class it names is bound at runtime (a runtime class name could be autoloaded)`, with the keyword shown as written.
- **Why the target is not checked:** in these positions the scan cannot know the target class. The rule therefore fails closed whatever the target.
- **Not refused (unchanged):**
  - `parent|self|static::__construct(…)` whose nearest function-like node is a method of a **class** — named or anonymous, including an anonymous class written inside a closure. These keep F10 (k)/(k′) through the declaring class.
  - Explicitly named `X::__construct(…)` in a trait or closure stays under F10 (k′): refused for S_k members only.
  - `parent::m()` for a method other than `__construct`.
  - Everything outside the Domain.
- **Statement of the limit:** a constructor call reached by other runtime means (for example reflection, which F8 already refuses) is not in scope.

**35.13.3 Test matrix** (new rows in `CommunicationDependencyScanTest`). "RED" means the row fails on `825ad2dba` by assertion, with 0 errors.

| ID | Domain source | Expect | On base |
|---|---|---|---|
| K-10 | trait method: `parent::__construct($i, $c);` | ✗ F10 (k″) | RED |
| K-11 | trait method: `self::__construct($i, $c);` | ✗ F10 (k″) | RED |
| K-12 | trait method: `static::__construct($i, $c);` | ✗ F10 (k″) | RED |
| K-13 | closure in a parentless class: `parent::__construct($i, $c);` | ✗ F10 (k″) | RED |
| K-14 | arrow function in a class whose parent is its own Domain `Base`: `fn (…) => parent::__construct($i, $c)` | ✗ F10 (k″) | RED |
| K-15 | closure: `self::__construct($i, $c);` | ✗ F10 (k″) | RED |
| K-16 | closure: `$f = parent::__construct(...);` (first-class callable) | ✗ F10 (k″) | RED |
| K-17 | `static function () { parent::__construct($i, $c); }` | ✗ F10 (k″) | RED |
| K-18 | trait method: `PARENT::__CONSTRUCT($i, $c);` (case) | ✗ F10 (k″) | RED |
| K″C-1 | class constructor: `parent::__construct($m)` (extends `\InvalidArgumentException`) | ✓ | pass (control) |
| K″C-2 | closure containing `new class ($x) extends Base { public function __construct($x) { parent::__construct($x); } }` | ✓ | pass (control) |
| K″C-3 | trait method: `\Exception::__construct($m)` (named, not S_k) | ✓ | pass (control) |
| K″C-4 | trait method: `parent::describe()` (not a constructor) | ✓ | pass (control) |
| K″C-5 | closure: `new \LimitIterator($it, 0, 5)` and `$this->m()` | ✓ | pass (control) |

**35.13.4 Sequence and faults.**
- **One behaviour, B4:** record RED for K-10 … K-18 (assertion failures, 0 errors, command and exit code); the minimum GREEN; then the full scan test.
- **Planted faults** (scratch copies loaded before the autoloader):

  | Fault | What it removes | Must catch |
  |---|---|---|
  | FK-4 | the trait branch | K-10, K-11, K-12, K-18 |
  | FK-5 | the closure/arrow branch | K-13 … K-17 |
  | FK-6 | "nearest function-like" replaced by "any enclosing closure" | K″C-2 |
  | F0 | — (the control) | nothing; it passes |

- **Regression:**
  - the full scan test and the boundary test (73);
  - the Architecture suite compared by test name with the C-1a-f run: 0 missing, only new tests, and the 72 environmental errors reported as baseline.
  - All earlier C-1a and C-1a-f rows stay unchanged: no existing assertion is changed.

**35.13.5 File allowlist.** The same as §35.6:
- the scan;
- the scan test;
- guide 02;
- the status column of `00_index.md`;
- new evidence under `docs/publicdigit/communication/evidence/2026-12-11-pbdigit446-c1a/followup-g/`, a README section, and SHA256SUMS lines.

Nothing else. Edits are made deliberately, with no rewrite scripts on code or tests.

**35.13.6 Guide and limits.**
- **Guide 02:** F10 (k″), with examples and the controls. **L-a is CLOSED** for every route found (D-555 (1), D-556 (1), D-557 (1)). The C1afR-1 "not covered" text is replaced by the rule.
- **Limits register:**
  - L-b and L-c are unchanged.
  - New residual: a trait or closure cannot call any `parent|self|static::__construct`, even to a harmless parent. This is accepted as fail-closed; write the call in a class method instead.

**35.13.7 Acceptance criteria.**
- **AC-g1:** every row of 35.13.3 holds.
- **AC-g2:** the B4 RED is recorded before GREEN.
- **AC-g3:** FK-4, FK-5 and FK-6 are caught, and F0 passes.
- **AC-g4:** scan, boundary and the Architecture suite by name hold, as in 35.13.4.
- **AC-g5:** only the files in the allowlist change; the checksums verify; there are no personal paths.
- **AC-g6:** guide 02 is accurate.
- **AC-g7:** a fresh independent review, then the Principal's decision on C-1a as a whole.

**Traceability:** C1afR-1 (the C-1a-f review, `825ad2dba`) → D-557 → F10 (k″) → K-10 … K-18, K″C-1 … 5, FK-4 … 6. **Risk tier:** R2 (§9; paths unchanged).

## 35.14 Rev 2.4.18 — C-1a-g widened after the plan review of Rev 2.4.17 (REVISE, R2417-1 … 7); D-558 (proposed for a fresh independent plan review)

**Status:** D-558 widened D-557 (1). It authorises **this plan revision only**; implementation needs a separate Principal GO after this revision passes review. C-1a is not accepted. **§35.14 supersedes §35.13 where they differ.**

**35.14.1 The plan review (REVISE) and how each finding is disposed.**

| Finding | Disposition |
|---|---|
| R2417-1 (blocker): instance, `new` and callable forms | **Covered** by the widened F10 (k″) (35.14.3, forms F2–F4); rows K-20 … K-27 |
| R2417-2 (blocker): property hooks | **Covered:** a fourth runtime-bound position, (ii) widened to "a method **or property hook** of a trait"; rows K-19, K-28 |
| R2417-3 (condition): there is no function-like stack | **Specified** in 35.14.2; new control K″C-8 |
| R2417-4 (note): RED and controls confirmed | Kept; every assertion checks the F10 (k″) message |
| R2417-5 (note): K-17 | **Relabelled:** a fail-closed row, not a proven route. `new static` in a static closure (K-24) is the proven route |
| R2417-6 (note): other contexts | Recorded: enums, interfaces, trait constants, `call_user_func` and string callables need no change |
| R2417-7 (note): the message | **Format fixed** in 35.14.3 |

**Spot check by Session A** (2026-12-13, `scanSource` on `825ad2dba`; obtained by this session, not independent): in a trait, `$this->__construct($i, $c)`, `new parent($i, $c)`, and `parent::__construct` inside a trait property hook each give 0 findings.

**35.14.2 Runtime-bound positions (the "nearest enclosing function-like").**
- **How GREEN tracks it:** GREEN adds a **function-like stack**, pushed and popped in `enter`/`leave` alongside the existing class-like stack. Its node set is exactly `Closure`, `ArrowFunction`, `ClassMethod`, `PropertyHook` and `Function_`; a promoted-parameter hook is a `PropertyHook`.
- **A position is runtime-bound when the nearest function-like is either:**
  - (i) a `Closure` or an `ArrowFunction` (static or not); or
  - (ii) a `ClassMethod` or `PropertyHook` whose owning class-like (the top of the class-like stack when it was pushed) is a **trait**.
- **Not runtime-bound:** a `ClassMethod` or `PropertyHook` owned by a class, named or anonymous, including an anonymous class written inside a closure or trait method. There the class is known, and F10 (k)/(k′) apply unchanged.

**35.14.3 The widened rule F10 (k″) (D-558 (1)).** In a runtime-bound Domain position, the following are refused (method and class keywords case-insensitive):

| Form | Syntax |
|---|---|
| F1 | a static call `parent|self|static::__construct(…)`, including the first-class-callable form |
| F2 | an instance call `<expr>->__construct(…)` or `<expr>?->__construct(…)`, including the first-class-callable form (`$this->__construct(...)`) |
| F3 | `new parent(…)`, `new self(…)` and `new static(…)` |
| F4 | a two-item callable-shaped array literal whose method part is `'__construct'`, whatever its first element (`[$this, '__construct']`, `[parent::class, '__construct']`, `[self::class, '__construct']`) |

- **String callables** (`'parent::__construct'`) are already refused by C1aR-3, and stay so.
- **Message format:** `F10 (k″): {form} inside a {position} — the class it names is bound at runtime (a runtime class name could be autoloaded)`.
  - `{form}` is one of `parent::__construct(…)`, `self::__construct(…)`, `static::__construct(…)`, `->__construct(…)`, `new parent(…)`, `new self(…)`, `new static(…)`, `[…, '__construct']`. The keyword is shown lower-cased.
  - `{position}` is one of `closure`, `arrow function`, `trait method`, `trait property hook`.
- **Not refused, and why:**
  - **Named construction** `new Issue(…)` anywhere: the class is fixed.
  - **Any of F1–F4 in a class-owned method or hook:** the class is known.
  - **Static calls to named methods** `self::of($v)` in a closure: not a constructor.
  - **`parent::m()`.**
  - **Callable arrays whose method is not `__construct`:** unchanged C1aR-3 rules.
- **Narrowness statement** (D-558 condition: no blanket prohibition):
  - The rule touches only F1–F4, and only in runtime-bound positions.
  - **Accepted residual:** a value-object idiom such as `array_map(fn ($v) => new self($v), $vs)` inside a static factory **is refused**, because `self` in a closure is rebound with the closure.
  - **The workaround is equivalent and clean:** `array_map(fn ($v) => self::of($v), $vs)` or `array_map(self::of(...), $vs)` (controls K″C-11, K″C-12).
  - This follows D-557 (1), which places closures in the fail-closed set. Allowing `new self` in closures lexically inside a class would contradict D-557. **The reviewer is asked to judge whether this residual is acceptable.**

**35.14.4 The PHP version boundary (verified 2026-12-13, D-558 (1)).**
- **What the repository declares and runs:**
  - `composer.json` `require.php` is `^8.3`, with no `config.platform`;
  - `nikic/php-parser` is v5.9.0;
  - the development runtime is PHP 8.5.11;
  - CI uses PHP 8.3 (`greenfield-merge-gate.yml` runs `composer merge-gate`, which includes the Architecture suite), and 8.2 in `membership-architecture.yml` and `regression-detector.yml`.
- **Property hooks are in scope.** They are PHP 8.4 syntax, and the composer floor admits 8.4 and 8.5 runtimes, so Domain code may legally contain them.
- **The new tests do not need PHP 8.4.** The scan parses test sources as strings with php-parser, which reads 8.4 syntax on any PHP version.
- **A finding outside this slice, recorded as PBDIGIT-452 (backlog, not authorised):** the existing pinned sets (L9, K-P) are PHP-8.5.11-specific, while the merge gate runs on 8.3. CI may therefore fail after a C-1a merge; this is inferred, not run. The 8.2 workflows also contradict the composer floor.

**35.14.5 The full test matrix for C-1a-g** (rows K-10 … K-18 and K″C-1 … 5 of §35.13.3 stand; K-17 is relabelled fail-closed). "RED" means the row fails on `825ad2dba` by assertion, with 0 errors.

| ID | Domain source | Expect | On base |
|---|---|---|---|
| K-19 | trait: `public string $h { set(string $v) { parent::__construct($this->i, $v); } }` | ✗ F1, trait property hook | RED |
| K-20 | trait method: `$this->__construct($i, $c);` | ✗ F2, trait method | RED |
| K-21 | closure: `$this?->__construct($i, $c);` | ✗ F2, closure | RED |
| K-22 | trait method: `return new parent($i, $c);` | ✗ F3 | RED |
| K-23 | arrow function: `fn () => new self($i, $c)` | ✗ F3 | RED |
| K-24 | `static function () { return new static($i, $c); }` (the proven route, R2417-5) | ✗ F3 | RED |
| K-25 | trait method: `array_map([$this, '__construct'], [$i], [$c]);` | ✗ F4 | RED |
| K-26 | closure: `array_map([parent::class, '__construct'], [$i], [$c]);` | ✗ F4 | RED |
| K-27 | trait method: `$f = $this->__construct(...);` | ✗ F2 | RED |
| K-28 | trait: a constructor with a promoted parameter whose `set` hook calls `parent::__construct(…)` | ✗ F1, trait property hook | RED |
| K″C-6 | final class static factory: `return new self($v);` | ✓ | pass |
| K″C-7 | final class property hook: `set (string $v) { $this->v = new Code($v); }` | ✓ | pass |
| K″C-8 | trait method containing `new class ($x) extends Base { public function __construct($x) { parent::__construct($x); } }` (R2417-3) | ✓ | pass |
| K″C-9 | closure: `array_map(fn ($r) => new Recipient($r), $rows)` (named class) | ✓ | pass |
| K″C-10 | closure: `array_map([$this, 'apply'], $xs)` | ✓ | pass |
| K″C-11 | arrow function in a static factory: `array_map(fn ($v) => self::of($v), $vs)` (the workaround) | ✓ | pass |
| K″C-12 | `array_map(self::of(...), $vs)` | ✓ | pass |
| K″C-13 | class method: `$this->__construct` is **not** used; `parent::__construct($m)` in the constructor of a class extending `\DomainException` | ✓ | pass |

The control sources must be valid Domain code under every other rule (the reviewer checks each one with `scanSource`).

**35.14.6 Sequence (one RED per behaviour, each recorded before its GREEN).**

| Behaviour | Covers | RED rows |
|---|---|---|
| B4a | the positions and F1 | K-10 … K-19, K-28 |
| B4b | F2 | K-20, K-21, K-27 |
| B4c | F3 | K-22, K-23, K-24 |
| B4d | F4 | K-25, K-26 |

**Planted faults:**

| Fault | What it does | Must catch |
|---|---|---|
| FK-4 | removes the trait branch | the trait rows |
| FK-5 | removes the closure/arrow branch | the closure and arrow rows |
| FK-6 | uses "any enclosing closure" instead of "nearest" | K″C-2, K″C-8 |
| FK-7 | removes the hook branch | K-19, K-28 |
| FK-8 | removes F3 | K-22 … K-24 |
| FK-9 | removes F2 | K-20, K-21, K-27 |
| FK-10 | removes F4 | K-25, K-26 |
| F0 | the control | nothing; it passes |

**Regression:** as §35.13.4.

**35.14.7 Allowlist, guide and acceptance.**
- **Allowlist:** as §35.13.5; the evidence goes under `followup-g/`.
- **Guide 02:**
  - F10 (k″), with its forms, positions, controls, the residual and the workaround;
  - L-a is **CLOSED** only once all rows pass. The guide states exactly which forms and positions are covered, so it makes no claim beyond the tests;
  - a pointer to PBDIGIT-452.
- **Acceptance:** AC-g1 … AC-g7 of §35.13.7, applied to the full matrix and faults above.

**Traceability:** C1afR-1 → D-557 → plan review R2417-1 … 7 → D-558 → F10 (k″) F1–F4 → K-10 … K-28, K″C-1 … 13, FK-4 … 10; PBDIGIT-452. **Risk tier:** R2 (§9; paths unchanged).

## 35.15 Rev 2.4.19 — the plan review of Rev 2.4.18 (REVISE, R2418-1 … 5) applied; D-559 (proposed for a fresh independent plan review)

**Status:**
- D-559 extends forms F2 and F4 to the whole Domain.
- This section is a **plan revision only**; implementation needs a separate Principal GO.
- C-1a is not accepted.
- **§35.15 supersedes §35.14 where they differ.**

**What the plan review confirmed:**
- every RED row K-10 … K-28 gives 0 findings on `825ad2dba`, so each would fail by assertion;
- the controls (except K″C-7, see R2418-3) give 0 findings;
- the `FunctionLike` set of php-parser 5.9.0 is exactly the five node types of §35.14.2;
- the PHP-version facts and PBDIGIT-452 are accurate;
- the accepted residual (`fn ($v) => new self($v)` refused; the workaround passes) is acceptable;
- many neighbouring forms are already refused: `new (parent::class)` and `$this->{'__construct'}` by F7, `ReflectionClass` by F8, `Closure::fromCallable` by F10 (d), `call_user_func_array` by F7 and F10 (a).

**35.15.1 R2418-1 (blocker) → D-559: where each form applies.**

| Form | Where it is refused |
|---|---|
| F1 `parent|self|static::__construct(…)` | runtime-bound positions only (D-558) |
| **F2** `<expr>->__construct(…)`, `<expr>?->__construct(…)`, first-class callable included | **every Domain position** (D-559) |
| F3 `new parent|self|static(…)` | runtime-bound positions only (D-558) |
| **F4** a callable-shaped array whose method part is `__construct` | **every Domain position** (D-559) |

- **Message `{position}`** gains **`any position`**, used for F2 and F4 outside runtime-bound positions. Inside them the specific position is named.
- **Narrowness:** an explicit instance `__construct` call, or a callable naming it, is not legitimate Domain code. Constructing an object is always `new X(…)` (control K″C-9) or a named factory (K″C-6).
- **New RED rows:**

  | ID | Domain source | Expect |
  |---|---|---|
  | K-29 | class method: `$it->__construct($a, $c);` (`object $it`) | ✗ F2, any position |
  | K-30 | class method: the same, with `\IteratorIterator $it` | ✗ F2 |
  | K-31 | class method: `return [$it, '__construct'];` | ✗ F4, any position |
  | K-32 | class method: `$f = $it->__construct(...);` | ✗ F2 |

**35.15.2 R2418-2: F4 is defined through `callableItems()`.**
- F4 reads the array with the existing `callableItems()` (PHP's key normalisation, `CommunicationDependencyScan.php:991`).
- Comparison is case-insensitive.
- **New RED rows:**

  | ID | Domain source | Expect |
  |---|---|---|
  | K-33 | `array_map([1 => '__construct', 0 => $this], …)` (reversed keys) | ✗ F4 |
  | K-34 | `[$it, '__CONSTRUCT']` | ✗ F4 |

- **The existing guard's string forms** (`'parent::__construct'`, `'X::__construct'`):
  - in callable positions they are refused by C1aR-3, as before;
  - outside callable positions a plain string is data and stays allowed. The §35.14.3 wording "already refused" is corrected to "**refused in callable positions** (C1aR-3)".

**35.15.3 R2418-3: control K″C-7 corrected.**
- **New source:** `public Code $v { set (Code|string $v) { $this->v = is_string($v) ? new Code($v) : $v; } }`.
- **Every control source must pass `php -l`** (recorded in the evidence) as well as `scanSource`.

**35.15.4 R2418-4: faults corrected.**
- **FK-6 is split:**
  - **FK-6a**, "any enclosing closure" instead of the nearest: must catch K″C-2;
  - **FK-6b**, the owner taken from the outermost class-like instead of the nearest: must catch K″C-8 and the new control **K″C-14**, a property hook inside an anonymous class inside a trait method (✓).
- **FK-7** (`PropertyHook` not pushed) is caught because **every K-row asserts the full F10 (k″) message, including the `{position}` text**. K-19 and K-28 then report `trait method` instead of `trait property hook`.
- **FK-9** (F2) must catch K-20, K-21, K-27, K-29, K-30 and K-32.
- **FK-10** (F4) must catch K-25, K-26, K-31, K-33 and K-34.
- **New FK-11:** F2 and F4 limited to runtime-bound positions again. Must catch K-29 … K-34.

**35.15.5 R2418-5: initializer positions.**
- **New RED row K-35:** a trait method whose parameter default is `new parent(new Agg(), 'X')`. Expect ✗ F3, trait method; this catches a fault that pushes the stack too late. **Fault FK-12** (push the function-like after its parameters) must catch it.
- **Stated limit L-d:** an attribute argument `#[A(new self())]` on a trait or class has no enclosing function-like. It is evaluated only by reflection outside the Domain, so it is recorded as a limit, not refused.

**35.15.6 Sequence and status entry.**

| Behaviour | Covers | RED rows |
|---|---|---|
| B4a | positions + F1 | K-10 … K-19, K-28 |
| B4b | F2, everywhere | K-20, K-21, K-27, K-29, K-30, K-32 |
| B4c | F3 | K-22, K-23, K-24, K-35 |
| B4d | F4, everywhere | K-25, K-26, K-31, K-33, K-34 |

- **Faults:** FK-4, FK-5, FK-6a, FK-6b, FK-7 … FK-12, and the control F0.
- **Status entry (D-556 (3)):** C-1a-g's row in `docs/publicdigit/DEVELOPMENT-STATUS.md` is written in the **main tree** by Session A's records commit, not on the branch. The worktree allowlist is unchanged.
- **Guide claim:** guide 02 and AC-g6 claim "L-a CLOSED" only for the forms and positions in this section, and only once every row passes. L-d is stated.

**Traceability:** D-558 → plan review R2418-1 … 5 → D-559 → F2/F4 everywhere; K-29 … K-35, K″C-7 corrected, K″C-14, FK-6a/6b, FK-11, FK-12; L-d. **Risk tier:** R2 (§9; paths unchanged).

## 35.16 Rev 2.4.20 — the plan review of Rev 2.4.19 (ACCEPT WITH CONDITIONS, R2419-1 … 7) applied editorially

**Status:** the review found no blocker. The conditions are applied here and stay within D-559; no ruling changes. **This is the implementation authority for C-1a-g once the Principal grants the separate GO (D-558 (2), D-559 (2)).** §35.16 supersedes §35.13 – §35.15 where they differ.

**What the review verified on `825ad2dba`:**
- K-10 … K-35 pass `php -l` and give 0 findings, so each is a genuine RED.
- K-35 autoloads at runtime.
- The controls K″C-1 … 14 (K″C-7 corrected) pass `php -l` and give 0 findings.
- FK-4 … FK-11 catch their rows, provided the assertions match the full message.
- The chain is consistent with D-555 … D-559.

**35.16.1 R2419-1 — the scope of F4 is stated exactly, with one fail-closed case and a limit.**
- **F4 refuses:**
  - a callable-shaped array whose method part is the **literal** string `'__construct'`, compared case-insensitively after `callableItems()` key normalisation;
  - **fail closed:** where `callableItems()` returns `false` (a computed key) and any item is the literal `'__construct'`, in any case. **New RED row K-36:** class method, `return [$k => $it, 1 => '__construct'];`.
- **New limit L-e:** a non-literal method part outside callable positions is not seen. Examples: a class constant `self::M` holding `'__construct'`, a concatenation `'__con'.'struct'`, a variable `$m`. In callable positions, F10 (g) and F7 already refuse these.
- **Guide wording:** "L-a CLOSED" is claimed for F4 only as "literal method part, case-insensitive, after key normalisation".

**35.16.2 R2419-2 — exact row sources and messages.**
- **Message grammar** (exact):
  `F10 (k″): {form} {where} — the class it names is bound at runtime (a runtime class name could be autoloaded)`
  - `{form}`, shown lower-cased: `parent::__construct(…)`, `self::__construct(…)`, `static::__construct(…)`, `->__construct(…)`, `new parent(…)`, `new self(…)`, `new static(…)`, `[…, '__construct']`.
  - `{where}`: `inside a closure`, `inside an arrow function`, `inside a trait method`, `inside a trait property hook`, or `in the Domain` (F2/F4 outside runtime-bound positions).
- **Every K-row asserts its literal message,** built from the row's form and position, and asserts no other new finding.
- **K-29 … K-34 are written in a final class's own method:** `{where}` = `in the Domain`.
- **K-28's source is fixed:** `trait T { public function __construct(public string $h { set(string $v) { parent::__construct(new \EmptyIterator(), $v); } }) {} }`. It uses `\EmptyIterator`, so no other rule fires.

**35.16.3 R2419-3 — FK-7's rationale is corrected.**
- If `PropertyHook` is not pushed:
  - **K-19** (the hook is the only function-like) gets **no** finding and fails for that reason;
  - **K-28** reports `inside a trait method` and fails on the message.
- Both rows catch FK-7.

**35.16.4 R2419-4 — faults and acceptance restated.**
- **FK-8 (F3 removed)** must catch K-22, K-23, K-24 and K-35.
- **FK-12, concretely:** the fault copy pushes the function-like in `leaveNode` of its parameters, so nodes under `params` are judged against the outer stack. It must catch K-35.
- **Acceptance:**
  - **AC-g1:** every row K-10 … K-36 and K″C-1 … K″C-12, K″C-14 holds.
  - **AC-g2:** one recorded RED per behaviour, B4a … B4d, before its GREEN. K-36 belongs to B4d.
  - **AC-g3:** FK-4, FK-5, FK-6a, FK-6b and FK-7 … FK-12 are caught, and F0 passes.
  - **AC-g4 … AC-g7:** unchanged.

**35.16.5 R2419-5 — residuals and an explicit strike.**
- **Limits register (§35.13.6), with these residuals added:**
  - F4 also refuses data lists such as `['__clone', '__construct']`;
  - F2 refuses a `$this->__construct()` "reset" idiom (write a named method instead);
  - `fn ($v) => new self($v)` is refused in closures (workaround: `self::of($v)`).
- **Struck:** the §35.14.3 bullet "Any of F1–F4 in a class-owned method or hook" is **struck** for F2 and F4 by D-559. It stands for F1 and F3 only. Late static binding in a class-owned method stays allowed, because the runtime subclass cannot be a member of S_k without F10 (k) refusing it.

**35.16.6 R2419-6 — L-d made precise.**
- **Refused:** attributes on trait methods, parameters, closures or hooks lie inside a function-like (the stack is pushed on enter), so F1/F3 there are refused.
- **L-d covers only:** attributes on class-likes, properties and constants. These have no enclosing function-like and are evaluated only by reflection outside the Domain.
- **Runtime-inert:** PHP 8.5 constant-expression first-class callables (`parent::__construct(...)` as a trait constant or property default) fail at runtime with "cannot be called statically". They are recorded as inert, not refused.

**35.16.7 R2419-7.** K″C-13 is **dropped**, because it duplicates K″C-1. The controls are K″C-1 … K″C-12 and K″C-14.

**Traceability:** D-559 → plan review R2419-1 … 7 → K-36, L-e, exact messages, FK-7/8/12 restated, residuals, L-d precise. **Risk tier:** R2.

## Appendix B. Extension and first PHP version of every Appendix A function (**129 since Rev 2.4.8**; 138 in Rev 2.4.6–2.4.7; generated by Reflection on PHP 8.5.11, versions hand-checked; the project floor is `^8.3`)
| Function | Extension | Since PHP |
|---|---|---|
| `strlen` | Core | ≤ 7.4 |
| `strcmp` | Core | ≤ 7.4 |
| `strncmp` | Core | ≤ 7.4 |
| `strcasecmp` | Core | ≤ 7.4 |
| `strncasecmp` | Core | ≤ 7.4 |
| `get_class` | Core | ≤ 7.4 |
| `is_a` | Core | ≤ 7.4 |
| `str_contains` | standard | 8.0 |
| `str_starts_with` | standard | 8.0 |
| `str_ends_with` | standard | 8.0 |
| `str_pad` | standard | ≤ 7.4 |
| `str_repeat` | standard | ≤ 7.4 |
| `str_replace` | standard | ≤ 7.4 |
| `str_split` | standard | ≤ 7.4 |
| `strtolower` | standard | ≤ 7.4 |
| `strtoupper` | standard | ≤ 7.4 |
| `ucfirst` | standard | ≤ 7.4 |
| `lcfirst` | standard | ≤ 7.4 |
| `ucwords` | standard | ≤ 7.4 |
| `trim` | standard | ≤ 7.4 |
| `ltrim` | standard | ≤ 7.4 |
| `rtrim` | standard | ≤ 7.4 |
| `substr` | standard | ≤ 7.4 |
| `substr_count` | standard | ≤ 7.4 |
| `strpos` | standard | ≤ 7.4 |
| `stripos` | standard | ≤ 7.4 |
| `strrpos` | standard | ≤ 7.4 |
| `strstr` | standard | ≤ 7.4 |
| `strrev` | standard | ≤ 7.4 |
| `strtr` | standard | ≤ 7.4 |
| `sprintf` | standard | ≤ 7.4 |
| `vsprintf` | standard | ≤ 7.4 |
| `number_format` | standard | ≤ 7.4 |
| `implode` | standard | ≤ 7.4 |
| `explode` | standard | ≤ 7.4 |
| `wordwrap` | standard | ≤ 7.4 |
| `bin2hex` | standard | ≤ 7.4 |
| `hex2bin` | standard | ≤ 7.4 |
| `base64_encode` | standard | ≤ 7.4 |
| `base64_decode` | standard | ≤ 7.4 |
| `md5` | standard | ≤ 7.4 |
| `sha1` | standard | ≤ 7.4 |
| `crc32` | standard | ≤ 7.4 |
| `array_map` | standard | ≤ 7.4 |
| `array_filter` | standard | ≤ 7.4 |
| `array_reduce` | standard | ≤ 7.4 |
| `array_values` | standard | ≤ 7.4 |
| `array_keys` | standard | ≤ 7.4 |
| `array_key_exists` | standard | ≤ 7.4 |
| `array_key_first` | standard | ≤ 7.4 |
| `array_key_last` | standard | ≤ 7.4 |
| `array_merge` | standard | ≤ 7.4 |
| `array_combine` | standard | ≤ 7.4 |
| `array_flip` | standard | ≤ 7.4 |
| `array_slice` | standard | ≤ 7.4 |
| `array_search` | standard | ≤ 7.4 |
| `array_unique` | standard | ≤ 7.4 |
| `array_diff` | standard | ≤ 7.4 |
| `array_diff_key` | standard | ≤ 7.4 |
| `array_intersect` | standard | ≤ 7.4 |
| `array_intersect_key` | standard | ≤ 7.4 |
| `array_fill` | standard | ≤ 7.4 |
| `array_fill_keys` | standard | ≤ 7.4 |
| `array_column` | standard | ≤ 7.4 |
| `array_chunk` | standard | ≤ 7.4 |
| `array_pad` | standard | ≤ 7.4 |
| `array_reverse` | standard | ≤ 7.4 |
| `array_sum` | standard | ≤ 7.4 |
| `array_product` | standard | ≤ 7.4 |
| `array_count_values` | standard | ≤ 7.4 |
| `array_is_list` | standard | 8.1 |
| `in_array` | standard | ≤ 7.4 |
| `count` | standard | ≤ 7.4 |
| `sort` | standard | ≤ 7.4 |
| `rsort` | standard | ≤ 7.4 |
| `usort` | standard | ≤ 7.4 |
| `uasort` | standard | ≤ 7.4 |
| `uksort` | standard | ≤ 7.4 |
| `ksort` | standard | ≤ 7.4 |
| `krsort` | standard | ≤ 7.4 |
| `asort` | standard | ≤ 7.4 |
| `arsort` | standard | ≤ 7.4 |
| `range` | standard | ≤ 7.4 |
| `min` | standard | ≤ 7.4 |
| `max` | standard | ≤ 7.4 |
| `abs` | standard | ≤ 7.4 |
| `intdiv` | standard | ≤ 7.4 |
| `round` | standard | ≤ 7.4 |
| `floor` | standard | ≤ 7.4 |
| `ceil` | standard | ≤ 7.4 |
| `fmod` | standard | ≤ 7.4 |
| `intval` | standard | ≤ 7.4 |
| `floatval` | standard | ≤ 7.4 |
| `strval` | standard | ≤ 7.4 |
| `boolval` | standard | ≤ 7.4 |
| `is_int` | standard | ≤ 7.4 |
| `is_string` | standard | ≤ 7.4 |
| `is_bool` | standard | ≤ 7.4 |
| `is_array` | standard | ≤ 7.4 |
| `is_float` | standard | ≤ 7.4 |
| `is_numeric` | standard | ≤ 7.4 |
| `is_null` | standard | ≤ 7.4 |
| `is_object` | standard | ≤ 7.4 |
| `is_iterable` | standard | ≤ 7.4 |
| `is_countable` | standard | ≤ 7.4 |
| `gettype` | standard | ≤ 7.4 |
| `get_debug_type` | standard | 8.0 |
| `gmdate` | date | ≤ 7.4 |
| `gmmktime` | date | ≤ 7.4 |
| `checkdate` | date | ≤ 7.4 |
| `preg_match` | pcre | ≤ 7.4 |
| `preg_match_all` | pcre | ≤ 7.4 |
| `preg_replace` | pcre | ≤ 7.4 |
| `preg_replace_callback` | pcre | ≤ 7.4 |
| `preg_split` | pcre | ≤ 7.4 |
| `preg_quote` | pcre | ≤ 7.4 |
| `preg_last_error` | pcre | ≤ 7.4 |
| `preg_last_error_msg` | pcre | 8.0 |
| `json_encode` | json | ≤ 7.4 |
| `json_decode` | json | ≤ 7.4 |
| `json_validate` | json | 8.3 |
| ~~`ctype_digit`~~ (removed in Rev 2.4.8, Q-C1-12 (a)) | ctype | ≤ 7.4 |
| ~~`ctype_alnum`~~ (removed in Rev 2.4.8, Q-C1-12 (a)) | ctype | ≤ 7.4 |
| ~~`ctype_alpha`~~ (removed in Rev 2.4.8, Q-C1-12 (a)) | ctype | ≤ 7.4 |
| ~~`ctype_xdigit`~~ (removed in Rev 2.4.8, Q-C1-12 (a)) | ctype | ≤ 7.4 |
| ~~`ctype_lower`~~ (removed in Rev 2.4.8, Q-C1-12 (a)) | ctype | ≤ 7.4 |
| ~~`ctype_upper`~~ (removed in Rev 2.4.8, Q-C1-12 (a)) | ctype | ≤ 7.4 |
| ~~`ctype_space`~~ (removed in Rev 2.4.8, Q-C1-12 (a)) | ctype | ≤ 7.4 |
| ~~`ctype_print`~~ (removed in Rev 2.4.8, Q-C1-12 (a)) | ctype | ≤ 7.4 |
| `mb_strlen` | mbstring | ≤ 7.4 |
| `mb_substr` | mbstring | ≤ 7.4 |
| `mb_strtolower` | mbstring | ≤ 7.4 |
| `mb_strtoupper` | mbstring | ≤ 7.4 |
| `mb_str_pad` | mbstring | 8.3 |
| `mb_check_encoding` | mbstring | ≤ 7.4 |
| `mb_str_split` | mbstring | ≤ 7.4 |
| `mb_strpos` | mbstring | ≤ 7.4 |
| ~~`iterator_to_array`~~ (removed in Rev 2.4.8, Q-C1-12 (a)) | SPL | ≤ 7.4 |

## 29. Traceability of the focused review of Rev 2.4.5 (C1P245-1 … C1P245-9)
| Id | Rev 2.4.6 |
|---|---|
| C1P245-1 (high) | P3 outside the Domain only; P8 without `\DateTimeImmutable` |
| C1P245-2 (high) | F10 (g): callable positions accept only closures, arrow functions, first-class callables or classified literals; F10 (d): `fromCallable`, callback-taking SPL classes; CE-10 |
| C1P245-3 | Q-C1-11 (a)'s limit stated: bans naming, not holding; options for closing it named |
| C1P245-4 | the freeze assumes Q-C1-11 (a); what reopens under (b)/(c) |
| C1P245-5 | F8 notes F10 (b) overrides it for dates |
| C1P245-6 | §14 sequence; §14.1 F1–F11 and Q-C1-1 … Q-C1-11; Q-C1-9 status consistent |
| C1P245-7 | F9 covers every call form; CE-10 includes method/static/`new` forms |
| C1P245-8 | `is_subclass_of` dropped (138); `is_a` and `get_class` conditions (F10 (h)) |
| C1P245-9 | L6 against Appendix B; §6 in the freeze; CE-8 relabelled |

## 30. Traceability of the re-check of Rev 2.4.6 (RC-1 … RC-5)
| Id | Rev 2.4.7 |
|---|---|
| RC-1 (high) | F10 (f′): no callable reference to an allowlisted higher-order function; CE-11 |
| RC-2 | F10 (g): a spread argument at or before a callable position is refused; CE-11 |
| RC-3 | §14.0 names Rev 2.4.7 |
| RC-4 | F10 (b): "ruled" |
| RC-5 | F10 (g): literal `null` allowed in a callable position |

## 31. Traceability of the Principal's reviewer's final review (2026-12-11)
| Point | Rev 2.4.8 |
|---|---|
| Q-C1-11 (a) recommended; honest enforcement boundary | §14 Q-C1-11 (limit already stated); D-20 closes the generic-input route for C-1b's own types |
| C-1b temporal representations, no `mixed`/`object` escape hatch, tested | D-20, `DomainTypingTest` |
| `iterator_to_array()` and indirect execution | removed (Q-C1-12 (a)); callables already governed by F7/F9/F10 (f), (f′), (g)/F11 |
| locale- and encoding-dependent functions | `ctype_*` removed; F10 (i) explicit `mb_*` encoding, `sprintf` formats, `SORT_LOCALE_STRING`; PCRE classes a stated limit; CE-12 |
| exact allowlist, PHP ^8.3, scope freeze | **129** (if Q-C1-12 (a)); Appendix B marks the removals; freeze names Rev 2.4.8 |

