# PBDIGIT-430 — knowledge-needs log (EKS-118 E-5, Session O-430)

**Append-only from its first commit.** Earlier entries are never edited; a correction is a new entry that names the entry it corrects.
**Authority:** D-499 (the Principal, 2026-12-03; annotation 2026-12-04), Organisation decision record
`docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:3090-3092`.
**Worktree / branch:** `../nrna1-pbdigit430` · `organisation/pbdigit430-iana-zone-known` (from `e7249a6a4`).
**This experiment is not blind.** Below is everything I knew before the briefing, and where it came from.

## (a) Initial session context that names EKS-118, the Organisation package, its decisions or this task

1. **The commission itself** (pasted as the session's first message). It names: EKS-118 E-5; D-499 and its 2026-12-04 annotation; PBDIGIT-430; the briefing command, with package `docs/knowledge/portal/packages/organisation.yaml` and path `app/Contexts/Organisation/Infrastructure/Calendar/PhpIanaZoneRules.php`; the task text "isKnown must accept only zone ids that \DateTimeZone constructs"; the RED expectation (`leapseconds` and `tzdata.zi` accepted as known); the branch name; the dev guide file name `developer_guide/organisation/06_pbdigit430_iana_zone_known.md`; and the files I must not open before this commit. **So the fix's direction (accept only constructible ids) was given to me before any reading.**
2. **The SessionStart hook** injected today's session-log excerpt (`.claude/sessions/2026-12-04.md`). It covers D-499: dev/test only; Session O-430 in its own worktree; D-471 conditions 1–3 and 6 apply; one Organisation briefing as E-5 under ARB R-104, with the knowledge-needs log committed first; D-471 condition 5 lifted only for this implementation and briefing; no merge, push, deployment or production use. It also covers the D-499 annotation (D-471 condition 4 is fulfilled, not lifted: G-2 passed 2026-12-02, CAP-03 plan §5 lines 101–103; R-104 does not replace condition 4).
3. The same hook listed the headings of `.claude/CONTEXT-publicdigit.md`: Session A's scope charter and slice 5.2/5.3, D-497, D-498. None names PBDIGIT-430. It also listed the CONTEXT.md lanes (KnowledgeOS manual theory, unrelated).
4. **Project instructions (`.claude/CLAUDE.md`, EKS-85 section).** They say "The only package today is the non-authoritative Membership pilot … other contexts are refused (`MISSING_PACKAGE`)". The commission implies an Organisation package now exists, so I take that sentence as stale (prior; not verified, since the package file is off-limits until Step 2).
5. A Stop-hook note pasted with the commission (CONTEXT.md not updated today). It is not about this task.

## (b) Repository files read before the briefing

- `docs/publicdigit/backlog/PBDIGIT-430-iana-zone-rules-iskown-accepts-non-zone-tzdb-entries.md` (whole)
- `app/Contexts/Organisation/Infrastructure/Calendar/PhpIanaZoneRules.php` (whole)
- `app/Contexts/Organisation/Application/Calendar/Ports/ZoneRules.php` (whole)
- `tests/Unit/Contexts/Organisation/Calendar/Infrastructure/PhpIanaZoneRulesTest.php` (whole)
- `tests/Architecture/OrganisationCalendarConversionGuardTest.php` (grep: `CONVERTER`, `CONVERSION` pattern, exemption at lines 83–87)
- `app/Contexts/Organisation/Application/Calendar/EstablishTimeZoneHandler.php:30-70`
- `app/Contexts/Organisation/Application/Published/OrganisationCalendarQuery.php:75-92` (+ grep for `ZoneRulesUnusable`)
- Organisation decision record (above): the rows D-499 (+ annotation), D-471, D-449, D-424 and D-239 read in full; the D-375 row by grep line.
- `docs/plans/20261127-1139-pl-13-p2-p3-organisation-calendar-store-and-governance-day-plan.md` (grep: lines 23, 100–106, 231, 289–290, 368–369, 556, 579). This is not the CAP-03 plan.
- `composer.json` (`"php": "^8.3"`); listings of `developer_guide/organisation/`, `docs/publicdigit/organisation/evidence/`, `…/2026-11-27-pl13-p2/`; `git worktree list`; grep for `isKnown(` callers in `app/`.
- **Not opened:** `docs/knowledge/portal/packages/organisation.yaml`, anything under `docs/eks/`, `docs/knowledgeos/backlog/EKS-118*`, `docs/plans/*cap03*`. `npm run eks:briefing` was not run. D-499's evidence column cites `docs/eks/evaluation/20261203-2300-eks-118-e5-commission-session-o430.md`; I did not open it.

## (c) Assumptions and prior knowledge

- PHP: `\DateTimeZone::listIdentifiers(ALL_WITH_BC)` returns backward-compatible links too. `new \DateTimeZone()` matches names **case-insensitively** (`europe/berlin` constructs). It throws `\DateInvalidTimeZoneException` (PHP ≥ 8.3) for unknown names. On distributions that use the system tzdb, the listing can include files under `/usr/share/zoneinfo` that are not zones.
- The local CLI PHP is the only runtime I can observe. There is no Dockerfile in the repository; `composer.json` only constrains `^8.3`.
- House conventions (from CLAUDE.md and the P2 evidence folder): test-first; one story ID in each commit subject; numbered `.txt` evidence files plus `SHA256SUMS`; a developer guide per step.

## Needs

Kinds: **task** (from the story and code) · **context** (known from the initial context) · **prior** (assumption). Entries 1–20 were logged at 06:17–06:25Z for reading done between about 06:08Z and 06:17Z; individual read times were not captured.

| # | UTC | Question | Kind | How answered | Before/after briefing |
|---|---|---|---|---|---|
| 1 | 2026-12-04T06:17Z | Is the change authorised, for whom, where, and what is out of scope? | context | Commission + SessionStart hook; confirmed in the decision record `…conventions.md:3090` (D-499 (1)–(4)) and `:3092` (annotation) | before |
| 2 | 2026-12-04T06:17Z | Does the defect reproduce on the project's runtime PHP and tzdb (the story says "not yet verified on the project's runtime PHP")? | task | Own probe: PHP 8.5.11, `timezone_version_get()` = 2026.3. 600 ids listed; exactly `leapseconds` and `tzdata.zi` throw `DateInvalidTimeZoneException`. Whether this CLI is "the project's runtime" is **open**: no Dockerfile; `composer.json:11` says `^8.3` only | before |
| 3 | 2026-12-04T06:18Z | What does "known zone" mean as a rule (exact text? links? fixed-offset zones?) | task | `PhpIanaZoneRules.php:17-20` (exact text; deprecated links included; tzdb fixed-offset zones like `Etc/GMT+2`, `EST` accepted, review P2-10 b); `ZoneRules.php:18` | before |
| 4 | 2026-12-04T06:18Z | Must `isKnown` stay silent (no operator warning)? | task | `ZoneRules.php:18`; `PhpIanaZoneRules.php:23`; P2 plan lines 102, 369, 579 (R2-3); test `PhpIanaZoneRulesTest.php:45` | before |
| 5 | 2026-12-04T06:18Z | Can the fix just "try to construct" the id? Construction is case-insensitive, so the exact-text rule would break. | task / prior | Prior PHP knowledge + test `PhpIanaZoneRulesTest.php:44` (`europe/berlin` must not be known). ⇒ Constraint: **keep the listed set and drop the ids that do not construct (intersection)**; do not replace the list with construction | before |
| 6 | 2026-12-04T06:19Z | What is the real consequence today of a stored non-zone id? (The story says `localDateOf` fails with `ZoneRulesUnusable`, so `today()` answers `Unavailable`.) | task | Own search: `isKnown` says true, so the guard at `PhpIanaZoneRules.php:44` passes and `new \DateTimeZone(...)` at `:50` throws **`DateInvalidTimeZoneException`, not `ZoneRulesUnusable`**. `OrganisationCalendarQuery.php:85` catches only `ZoneRulesUnusable`, so the exception would **propagate** out of `today()` instead of answering `Unavailable`. The story's consequence line is imprecise; the real effect is worse (an unnamed failure). The fix to `isKnown` also closes this path, because `:44` then throws `ZoneRulesUnusable` | before |
| 7 | 2026-12-04T06:19Z | Who consumes `isKnown`? | task | grep: `EstablishTimeZoneHandler.php:53` (→ `UnknownZone`, no write) and `PhpIanaZoneRules.php:44` (→ `ZoneRulesUnusable` + one warning). No other caller in `app/` | before |
| 8 | 2026-12-04T06:20Z | Does building `\DateTimeZone` inside `isKnown` violate the one-conversion guard (D-356 / D-453)? | task | `OrganisationCalendarConversionGuardTest.php:26,83-87`: `PhpIanaZoneRules.php` is the exempt `CONVERTER`, so it is allowed there | before |
| 9 | 2026-12-04T06:20Z | Should the domain `ZoneId` reject such ids instead of the adapter? | task / prior | D-499 (1) names the fix "in `PhpIanaZoneRules::isKnown`"; story "Next step": "in the P2 adapter". The domain knows only the shape, not the tzdb (D-239: "the domain never sees a time zone" principle stands). ⇒ adapter only | before |
| 10 | 2026-12-04T06:20Z | Is a new architecture decision needed before RED? | task | No: D-471 and D-499 (1) record the decision "accepts only identifiers `\DateTimeZone` can construct" (`…conventions.md:2922, 3090`) | before |
| 11 | 2026-12-04T06:21Z | Which existing tests bind this change? | task | `PhpIanaZoneRulesTest` (7 tests), `OrganisationCalendarConversionGuardTest`, `OrganisationServiceProviderTest`, `PostgresOrganisationCalendarQueryTest` (grep). The commission asks for "the Organisation calendar tests and the Architecture suite" | before |
| 12 | 2026-12-04T06:21Z | Which runner and harness do the Organisation calendar Feature (PostgreSQL) tests need, and is a protected database touched? | task | **open**. D-424 mentions "the P2 PostgreSQL set … in the isolated harness"; the harness itself is still to find | before |
| 13 | 2026-12-04T06:21Z | How do I run tests in a fresh worktree (it has no `vendor/`)? | task | **open** (other worktrees, e.g. `nrna1-s6e`, have their own `vendor/` directory) | before |
| 14 | 2026-12-04T06:22Z | The cost of constructing 600 zones: is caching allowed, and per instance or static? | task | Own judgment: the existing `$known` is memoised per instance (`PhpIanaZoneRules.php:29,37`); keep the same lifetime | before |
| 15 | 2026-12-04T06:22Z | Are there other non-zone entries on other platforms or tzdb sources (`posixrules`, `Factory`, `localtime`, `zone.tab` …)? | prior | **open** for other builds. The intersection rule (5) covers any such entry generically, so no list of names is hard-coded | before |
| 16 | 2026-12-04T06:23Z | Where do the evidence files go, and in what form? | task | Commission (this folder; RED/GREEN evidence) + the P2 convention `docs/publicdigit/organisation/evidence/2026-11-27-pl13-p2/` (numbered `.txt`, `SHA256SUMS`) | before |
| 17 | 2026-12-04T06:23Z | What is the risk tier, and which plan form? | task | **open**: run `npm run engineering-path:classify` in Step 3. The commission says EP-01-Light suffices | before |
| 18 | 2026-12-04T06:23Z | Where is the plan stored? | context | `CLAUDE.md` / ES-004.2: `docs/plans/YYYYMMDD-HHMM-…-plan.md` | before |
| 19 | 2026-12-04T06:24Z | Commit-message and session bookkeeping conventions (story ID, session log, CONTEXT routing)? | context | `.claude/CLAUDE.md`: `(PBDIGIT-430)` in every subject; `app/` work routes to `.claude/CONTEXT-publicdigit.md`; session log `.claude/sessions/2026-12-04.md` (append) | before |
| 20 | 2026-12-04T06:24Z | Does the published contract (`CalendarRefusal`, the `ZoneRules` docblock) change? | task | Own reading: no. `isKnown`'s contract "whether the installed rules know this zone identifier (exact)" (`ZoneRules.php:18`) is unchanged; the fix makes the adapter honour it | before |
